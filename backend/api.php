<?php
session_start();
require_once 'conexao.php';
header('Content-Type: application/json');

// Garante o fuso horário correto do Brasil em todas as operações
date_default_timezone_set('America/Sao_Paulo');

// Essa função devolve só o texto do SIGNAL das triggers, sem o código SQLSTATE na frente
function mensagemErro($e) {
    return ($e instanceof PDOException && isset($e->errorInfo[2])) ? $e->errorInfo[2] : $e->getMessage();
}

$acao = $_GET['acao'] ?? '';
$dados = json_decode(file_get_contents("php://input"));

// ==========================================
//   ROTAS COMUNS (RECEPÇÃO E GERÊNCIA)
// ==========================================
switch ($acao) {
    
    case 'buscar_quartos':
        try {
            // A grade vem da View vw_quartos_ativos, com o hóspede atual de cada quarto ocupado
            $sql = "SELECT v.numero_quarto, v.status_quarto, v.nome_categoria, v.valor_hora,
                           c.nome AS hospede, l.data_hora_entrada AS entrada
                    FROM vw_quartos_ativos v
                    LEFT JOIN locacao l ON l.numero_quarto = v.numero_quarto AND l.data_hora_saida IS NULL
                    LEFT JOIN cliente c ON c.id_cliente = l.id_cliente
                    ORDER BY v.numero_quarto ASC";
            $stmt = $pdo->query($sql);
            echo json_encode(['sucesso' => true, 'quartos' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        }
        exit;

    case 'fazer_checkin':
        if (!empty($dados->quarto) && !empty($dados->nome) && !empty($dados->cpf) && !empty($dados->telefone) && !empty($dados->data_nascimento) && !empty($dados->data_hora_entrada)) {
            try {
                $pdo->beginTransaction();

                // Cliente que já se hospedou é encontrado pelo CPF (índice idx_cliente_cpf) e tem os dados atualizados
                $stmtBusca = $pdo->prepare("SELECT id_cliente FROM cliente WHERE cpf = :cpf");
                $stmtBusca->execute([':cpf' => $dados->cpf]);
                $id_cliente = $stmtBusca->fetchColumn();

                $dadosCliente = [
                    ':nome'            => $dados->nome,
                    ':cpf'             => $dados->cpf,
                    ':telefone'        => $dados->telefone,
                    ':data_nascimento' => $dados->data_nascimento
                ];
                if ($id_cliente) {
                    $sqlCliente = "UPDATE cliente SET nome = :nome, telefone = :telefone, data_nascimento = :data_nascimento WHERE cpf = :cpf";
                    $pdo->prepare($sqlCliente)->execute($dadosCliente);
                } else {
                    $sqlCliente = "INSERT INTO cliente (nome, cpf, telefone, data_nascimento) VALUES (:nome, :cpf, :telefone, :data_nascimento)";
                    $pdo->prepare($sqlCliente)->execute($dadosCliente);
                    $id_cliente = $pdo->lastInsertId();
                }

                $dataEntrada   = str_replace('T', ' ', $dados->data_hora_entrada);
                $saidaEstimada = !empty($dados->data_hora_saida_estimada)
                    ? str_replace('T', ' ', $dados->data_hora_saida_estimada)
                    : null;

                $sqlLocacao = "INSERT INTO locacao (id_cliente, numero_quarto, data_hora_entrada, data_hora_saida_estimada, tempo_estimado_horas, placa_veiculo, status_caixa)
                               VALUES (:id_cliente, :quarto, :entrada, :saida_estimada, 0, :placa, 'Aberto')";
                $stmtLocacao = $pdo->prepare($sqlLocacao);
                $stmtLocacao->execute([
                    ':id_cliente'     => $id_cliente,
                    ':quarto'         => $dados->quarto,
                    ':entrada'        => $dataEntrada,
                    ':saida_estimada' => $saidaEstimada,
                    ':placa'          => $dados->placa_veiculo ?? null
                ]);

                // O quarto passa a Ocupado pela trigger trg_locacao_checkin

                $pdo->commit();
                echo json_encode(['sucesso' => true, 'mensagem' => 'Check-in realizado com sucesso!']);
            } catch (Exception $e) {
                $pdo->rollBack();
                echo json_encode(['sucesso' => false, 'mensagem' => mensagemErro($e)]);
            }
        } else {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha todos os campos obrigatórios.']);
        }
        exit;

    case 'obter_detalhes_checkout':
        if (!empty($_GET['quarto'])) {
            try {
                // Alterado para usar a View vw_locacoes_detalhadas
                $sql = "SELECT id_locacao, data_hora_entrada, data_hora_saida_estimada, nome, valor_hora
                        FROM vw_locacoes_detalhadas
                        WHERE numero_quarto = :quarto AND data_hora_saida IS NULL
                        LIMIT 1";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':quarto' => $_GET['quarto']]);
                $locacao = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($locacao) {
                    $entrada = new DateTime($locacao['data_hora_entrada']);
                    $estimada = $locacao['data_hora_saida_estimada']
                        ? (new DateTime($locacao['data_hora_saida_estimada']))->format('d/m/Y H:i')
                        : null;
                    echo json_encode([
                        'sucesso'                   => true,
                        'id_locacao'                => $locacao['id_locacao'],
                        'nome'                      => $locacao['nome'],
                        'entrada'                   => $entrada->format('d/m/Y H:i'),
                        'data_hora_entrada_iso'     => $locacao['data_hora_entrada'],
                        'data_hora_saida_estimada'  => $locacao['data_hora_saida_estimada'],
                        'saida_estimada_formatada'  => $estimada,
                        'valor_hora'                => $locacao['valor_hora']
                    ]);
                } else {
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Nenhuma locação ativa encontrada.']);
                }
            } catch (Exception $e) {
                echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
            }
        }
        exit;

    case 'fazer_checkout':
        if (!empty($dados->id_locacao) && !empty($dados->quarto) && !empty($dados->data_hora_saida)) {
            try {
                $pdo->beginTransaction();

                $dataSaida = str_replace('T', ' ', $dados->data_hora_saida);

                // Calcula o valor com mínimo de 1 hora e fração de hora cobrada como hora inteira
                $stmt = $pdo->prepare("SELECT GREATEST(1, CEIL(TIMESTAMPDIFF(MINUTE, l.data_hora_entrada, :saida) / 60)) * cq.valor_hora AS total,
                                              l.data_hora_entrada < :saida2 AS saida_valida
                                       FROM locacao l
                                       INNER JOIN quarto q            ON l.numero_quarto = q.numero_quarto
                                       INNER JOIN categoria_quarto cq ON q.codigo_categoria = cq.codigo_categoria
                                       WHERE l.id_locacao = :id AND l.data_hora_saida IS NULL");
                $stmt->execute([':saida' => $dataSaida, ':saida2' => $dataSaida, ':id' => $dados->id_locacao]);
                $calculo = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$calculo || !$calculo['saida_valida']) {
                    $pdo->rollBack();
                    $mensagem = !$calculo ? 'Locação não encontrada ou já encerrada.' : 'A saída deve ser posterior à entrada.';
                    echo json_encode(['sucesso' => false, 'mensagem' => $mensagem]);
                    exit;
                }

                // Fecha a locação, e a trigger trg_locacao_checkout manda o quarto para a limpeza
                $pdo->prepare("UPDATE locacao SET data_hora_saida = :saida, valor_total = :total WHERE id_locacao = :id")
                    ->execute([':saida' => $dataSaida, ':total' => $calculo['total'], ':id' => $dados->id_locacao]);

                $pdo->commit();
                echo json_encode(['sucesso' => true, 'mensagem' => 'Check-out efetuado! Quarto enviado para a limpeza.']);
            } catch (Exception $e) {
                $pdo->rollBack();
                echo json_encode(['sucesso' => false, 'mensagem' => mensagemErro($e)]);
            }
        }
        exit;

    case 'cancelar_checkin':
        if (!empty($dados->id_locacao)) {
            try {
                $pdo->beginTransaction();

                $stmtCli = $pdo->prepare("SELECT id_cliente FROM locacao WHERE id_locacao = :id AND data_hora_saida IS NULL");
                $stmtCli->execute([':id' => $dados->id_locacao]);
                $id_cliente = $stmtCli->fetchColumn();
                if (!$id_cliente) {
                    $pdo->rollBack();
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Locação não encontrada ou já encerrada.']);
                    exit;
                }

                // Exclui a locação lançada por engano, e a trigger trg_locacao_cancelada libera o quarto
                $pdo->prepare("DELETE FROM locacao WHERE id_locacao = :id AND data_hora_saida IS NULL")
                    ->execute([':id' => $dados->id_locacao]);
                // O cliente continua cadastrado, porque agora o cadastro também é feito na tela de Clientes

                $pdo->commit();
                echo json_encode(['sucesso' => true, 'mensagem' => 'Check-in cancelado e quarto liberado.']);
            } catch (Exception $e) {
                $pdo->rollBack();
                echo json_encode(['sucesso' => false, 'mensagem' => mensagemErro($e)]);
            }
        }
        exit;

    case 'finalizar_limpeza':
        if (!empty($dados->quarto)) {
            try {
                $sql = "UPDATE quarto SET status_quarto = 'Livre' WHERE numero_quarto = :quarto";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':quarto' => $dados->quarto]);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Quarto higienizado e liberado!']);
            } catch (Exception $e) {
                echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
            }
        }
        exit;

    // Essa rota lista os clientes com quantas hospedagens cada um tem e se está hospedado agora
    case 'listar_clientes':
        try {
            $sql = "SELECT c.id_cliente, c.nome, c.cpf, c.telefone, c.data_nascimento,
                           COUNT(l.id_locacao) AS hospedagens,
                           MAX(l.data_hora_entrada) AS ultima_entrada,
                           MAX(CASE WHEN l.id_locacao IS NOT NULL AND l.data_hora_saida IS NULL THEN l.numero_quarto END) AS quarto_atual,
                           (SELECT l2.placa_veiculo FROM locacao l2
                            WHERE l2.id_cliente = c.id_cliente AND l2.placa_veiculo IS NOT NULL AND l2.placa_veiculo <> ''
                            ORDER BY l2.data_hora_entrada DESC LIMIT 1) AS ultima_placa
                    FROM cliente c
                    LEFT JOIN locacao l ON l.id_cliente = c.id_cliente
                    GROUP BY c.id_cliente, c.nome, c.cpf, c.telefone, c.data_nascimento
                    ORDER BY c.nome ASC";
            echo json_encode(['sucesso' => true, 'clientes' => $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC)]);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        }
        exit;

    // Essa rota cadastra um cliente novo ou altera um existente, conforme venha ou não o id
    case 'salvar_cliente':
        if (empty($dados->nome) || empty($dados->cpf) || empty($dados->telefone) || empty($dados->data_nascimento)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha nome, CPF, telefone e nascimento.']);
            exit;
        }
        try {
            $campos = [
                ':nome'            => trim($dados->nome),
                ':cpf'             => $dados->cpf,
                ':telefone'        => $dados->telefone,
                ':data_nascimento' => $dados->data_nascimento
            ];
            if (!empty($dados->id_cliente)) {
                $campos[':id'] = $dados->id_cliente;
                $pdo->prepare("UPDATE cliente SET nome = :nome, cpf = :cpf, telefone = :telefone, data_nascimento = :data_nascimento WHERE id_cliente = :id")
                    ->execute($campos);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Dados do cliente atualizados.']);
            } else {
                $pdo->prepare("INSERT INTO cliente (nome, cpf, telefone, data_nascimento) VALUES (:nome, :cpf, :telefone, :data_nascimento)")
                    ->execute($campos);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Cliente cadastrado.']);
            }
        } catch (PDOException $e) {
            // 23000 é a violação do índice único idx_cliente_cpf
            $mensagem = $e->getCode() == 23000 ? 'Já existe um cliente com este CPF.' : mensagemErro($e);
            echo json_encode(['sucesso' => false, 'mensagem' => $mensagem]);
        }
        exit;

    // Essa rota exclui um cliente, desde que ele não tenha nenhuma hospedagem no histórico
    case 'excluir_cliente':
        if (empty($dados->id_cliente)) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Cliente não informado.']);
            exit;
        }
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM locacao WHERE id_cliente = :id");
            $stmt->execute([':id' => $dados->id_cliente]);
            if ($stmt->fetchColumn() > 0) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Este cliente tem hospedagens no histórico e não pode ser excluído.']);
                exit;
            }
            $pdo->prepare("DELETE FROM cliente WHERE id_cliente = :id")->execute([':id' => $dados->id_cliente]);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Cliente excluído.']);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => mensagemErro($e)]);
        }
        exit;
}

// ==========================================
//   BARREIRA DE SEGURANÇA ADMINISTRATIVA
// ==========================================
if (!in_array($_SESSION['nivel'] ?? '', ['admin', 'gerente'])) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Acesso negado.']);
    exit;
}

// Preço da hora e criação, desativação ou reativação de quarto ficam só com o admin
$soAdmin = ['atualizar_preco', 'salvar_categoria', 'excluir_categoria', 'adicionar_quarto', 'desativar_quarto', 'reativar_quarto'];
if (in_array($acao, $soAdmin) && $_SESSION['nivel'] !== 'admin') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Apenas o administrador pode fazer esta alteração.']);
    exit;
}

// ==========================================
//   ROTAS EXCLUSIVAS DO ADMINISTRADOR
// ==========================================
switch ($acao) {
    
    case 'dados_painel':
        try {
            $sqlFat = "SELECT SUM(valor_total) as total FROM locacao WHERE status_caixa = 'Aberto' AND data_hora_saida IS NOT NULL";
            $stmtFat = $pdo->query($sqlFat);
            $faturamento = $stmtFat->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            $sqlCat = "SELECT cq.codigo_categoria, cq.nome_categoria, cq.valor_hora, COUNT(q.numero_quarto) AS qtd_quartos
                       FROM categoria_quarto cq
                       LEFT JOIN quarto q ON q.codigo_categoria = cq.codigo_categoria
                       GROUP BY cq.codigo_categoria, cq.nome_categoria, cq.valor_hora
                       ORDER BY cq.codigo_categoria";
            $stmtCat = $pdo->query($sqlCat);
            $categorias = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode(['sucesso' => true, 'faturamento' => $faturamento, 'categorias' => $categorias]);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        }
        break;

    case 'atualizar_preco':
        if (!empty($dados->codigo) && !empty($dados->novo_preco)) {
            try {
                $sql = "UPDATE categoria_quarto SET valor_hora = :preco WHERE codigo_categoria = :codigo";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':preco' => $dados->novo_preco, ':codigo' => $dados->codigo]);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Preço atualizado com sucesso!']);
            } catch (Exception $e) {
                echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
            }
        }
        break;

    // Essa rota cria uma categoria nova ou altera nome e preço de uma existente
    case 'salvar_categoria':
        $nome  = trim($dados->nome ?? '');
        $preco = (float) ($dados->valor_hora ?? 0);
        if ($nome === '' || $preco <= 0) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Informe o nome e um preço da hora maior que zero.']);
            break;
        }
        try {
            if (!empty($dados->codigo)) {
                $pdo->prepare("UPDATE categoria_quarto SET nome_categoria = :nome, valor_hora = :preco WHERE codigo_categoria = :codigo")
                    ->execute([':nome' => $nome, ':preco' => $preco, ':codigo' => $dados->codigo]);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Categoria atualizada.']);
            } else {
                // codigo_categoria não é auto incremento, então o próximo código é o maior mais 1
                $codigo = (int) $pdo->query("SELECT COALESCE(MAX(codigo_categoria), 0) + 1 FROM categoria_quarto")->fetchColumn();
                $pdo->prepare("INSERT INTO categoria_quarto (codigo_categoria, nome_categoria, valor_hora) VALUES (:codigo, :nome, :preco)")
                    ->execute([':codigo' => $codigo, ':nome' => $nome, ':preco' => $preco]);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Categoria criada.']);
            }
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => mensagemErro($e)]);
        }
        break;

    // Essa rota exclui uma categoria que não tem nenhum quarto ligado a ela
    case 'excluir_categoria':
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM quarto WHERE codigo_categoria = :codigo");
            $stmt->execute([':codigo' => $dados->codigo ?? 0]);
            if ($stmt->fetchColumn() > 0) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Há quartos nesta categoria. Mude a categoria deles antes de excluir.']);
                break;
            }
            $pdo->prepare("DELETE FROM categoria_quarto WHERE codigo_categoria = :codigo")->execute([':codigo' => $dados->codigo]);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Categoria excluída.']);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => mensagemErro($e)]);
        }
        break;

    case 'fechar_caixa':
        try {
            $sql = "UPDATE locacao SET status_caixa = 'Fechado' WHERE status_caixa = 'Aberto' AND data_hora_saida IS NOT NULL";
            $pdo->query($sql);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Faturamento fechado com sucesso! Turno encerrado.']);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        }
        break;

    case 'buscar_historico':
        try {
            // Alterado para usar a View vw_locacoes_detalhadas
            $sql = "SELECT id_locacao, data_hora_entrada, data_hora_saida, valor_total, nome, numero_quarto
                    FROM vw_locacoes_detalhadas
                    ORDER BY data_hora_entrada DESC
                    LIMIT 50";
            $stmt = $pdo->query($sql);
            $historico = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($historico as &$linha) {
                $linha['entrada'] = date('d/m/Y H:i', strtotime($linha['data_hora_entrada']));
                $linha['saida']   = $linha['data_hora_saida']
                    ? date('d/m/Y H:i', strtotime($linha['data_hora_saida']))
                    : null;
            }
            echo json_encode(['sucesso' => true, 'historico' => $historico]);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        }
        break;

    case 'buscar_historico_caixa':
        try {
            $sql = "SELECT DATE(data_hora_saida) as data_fechamento, SUM(valor_total) as total_dia, COUNT(id_locacao) as qtd_locacoes
                    FROM locacao WHERE status_caixa = 'Fechado' AND data_hora_saida IS NOT NULL
                    GROUP BY DATE(data_hora_saida) ORDER BY data_fechamento DESC LIMIT 30";
            $stmt = $pdo->query($sql);
            $historico = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($historico as &$linha) {
                $linha['data_formatada'] = date('d/m/Y', strtotime($linha['data_fechamento']));
            }
            echo json_encode(['sucesso' => true, 'historico' => $historico]);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        }
        break;

    case 'buscar_historico_mes':
        try {
            // Usa a View vw_faturamento_mensal
            $sql = "SELECT mes_ano, total_mes, qtd_locacoes
                    FROM vw_faturamento_mensal
                    ORDER BY ano DESC, mes DESC
                    LIMIT 24";
            
            $stmt = $pdo->query($sql);
            $historico_mes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode(['sucesso' => true, 'historico' => $historico_mes]);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        }
        break;

    case 'adicionar_quarto':
        if (!empty($dados->numero) && !empty($dados->categoria)) {
            try {
                $stmtCheck = $pdo->prepare("SELECT numero_quarto FROM quarto WHERE numero_quarto = :numero");
                $stmtCheck->execute([':numero' => $dados->numero]);
                if ($stmtCheck->rowCount() > 0) {
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: Este número de quarto já existe!']);
                    exit;
                }
                $sql = "INSERT INTO quarto (numero_quarto, codigo_categoria, status_quarto) VALUES (:numero, :categoria, 'Livre')";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':numero' => $dados->numero, ':categoria' => $dados->categoria]);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Novo quarto construído e liberado!']);
            } catch (Exception $e) {
                echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
            }
        }
        break;

    case 'editar_quarto':
        if (!empty($dados->numero) && !empty($dados->nova_categoria)) {
            try {
                $sql = "UPDATE quarto SET codigo_categoria = :categoria WHERE numero_quarto = :numero";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':categoria' => $dados->nova_categoria, ':numero' => $dados->numero]);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Categoria do quarto atualizada com sucesso!']);
            } catch (Exception $e) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
            }
        }
        break;

    case 'buscar_quartos_inativos':
        try {
            // Alterado para usar a View vw_quartos_inativos
            $sql = "SELECT numero_quarto, nome_categoria
                    FROM vw_quartos_inativos
                    ORDER BY numero_quarto ASC";
            $stmt = $pdo->query($sql);
            echo json_encode(['sucesso' => true, 'quartos' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
        } catch (Exception $e) {
            echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        }
        break;

    case 'reativar_quarto':
        if (!empty($dados->numero)) {
            try {
                $sql = "UPDATE quarto SET ativo = 1, status_quarto = 'Livre' WHERE numero_quarto = :numero";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':numero' => $dados->numero]);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Quarto reativado com sucesso!']);
            } catch (Exception $e) {
                echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
            }
        }
        break;

    case 'desativar_quarto':
        if (!empty($dados->numero)) {
            try {
                $stmtCheck = $pdo->prepare("SELECT status_quarto FROM quarto WHERE numero_quarto = :numero AND ativo = 1");
                $stmtCheck->execute([':numero' => $dados->numero]);
                $quarto = $stmtCheck->fetch(PDO::FETCH_ASSOC);

                if (!$quarto) {
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Quarto não encontrado.']);
                    exit;
                }
                if ($quarto['status_quarto'] !== 'Livre') {
                    echo json_encode(['sucesso' => false, 'mensagem' => 'Não é possível desativar um quarto ocupado ou em limpeza.']);
                    exit;
                }

                $sql = "UPDATE quarto SET ativo = 0 WHERE numero_quarto = :numero";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':numero' => $dados->numero]);
                echo json_encode(['sucesso' => true, 'mensagem' => 'Quarto desativado com sucesso!']);
            } catch (Exception $e) {
                echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
            }
        }
        break;

    default:
        echo json_encode(['sucesso' => false, 'mensagem' => 'Ação não encontrada ou inválida.']);
        break;
}
?>