<?php
session_start();
require 'db/connection.php';

if(isset($_POST['texto'])){

    $id_usuario = '1';    
    $texto = filter_input(INPUT_POST, 'texto', FILTER_SANITIZE_SPECIAL_CHARS);

    $stmt = $pdo->prepare("INSERT INTO lista (id_usuario, texto) VALUES (:id_usuario, :texto)");
    $stmt->bindValue(':id_usuario', $id_usuario);
    $stmt->bindValue(':texto', $texto);
    $stmt->execute();

    $_SESSION['success'] = "Tarefa adicionada com sucesso!";
    header("Location: index.php");
    exit;
}

$id_usuario = 1;
$sql = $pdo->prepare("SELECT * FROM lista WHERE id_usuario = ? ORDER BY id DESC");
$sql->execute([$id_usuario]);
$tarefas = $sql->fetchAll(PDO::FETCH_ASSOC);

// Contadores
$total = count($tarefas);
$pendentes = 0;
$concluidas = 0;

foreach ($tarefas as $t) {
    if ($t['concluido'] == 0) {
        $pendentes++;
    } else {
        $concluidas++;
    }
}

// Atualizar concluído
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Busca o estado atual
    $sql = $pdo->prepare("SELECT concluido FROM lista WHERE id = ?");
    $sql->execute([$id]);
    $tarefa = $sql->fetch(PDO::FETCH_ASSOC);

    if ($tarefa) {
        $novoEstado = $tarefa['concluido'] ? 0 : 1;

        $update = $pdo->prepare("UPDATE lista SET concluido = ? WHERE id = ?");
        $update->execute([$novoEstado, $id]);

        if ($novoEstado == 1) {
            $_SESSION['success'] = "Tarefa marcada como concluída!";
        } else {
            $_SESSION['success'] = "Tarefa marcada como pendente!";
        }
    }

    // Recarrega a página
    header("Location: index.php");
    exit;
}

// Deletar tarefa
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $delete = $pdo->prepare("DELETE FROM lista WHERE id = ?");
    $delete->execute([$id]);

    $_SESSION['success'] = "Tarefa excluída com sucesso!";

    header("Location: index.php");
    exit;
}


// Editar tarefa
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id']) && isset($_GET['texto'])) {
    $id = intval($_GET['id']);
    $texto = trim($_GET['texto']);

    if ($texto !== "") {
        $update = $pdo->prepare("UPDATE lista SET texto = ? WHERE id = ?");
        $update->execute([$texto, $id]);

        $_SESSION['success'] = "Tarefa atualizada com sucesso!";
    }

    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List - Gerenciador de Tarefas</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php include('include/cabecalho.php'); ?>

        <main class="main">
<?php if(isset($_SESSION['success'])): ?>
    <div id="alert" class="alert-box" 
         style="animation: fadeInFromTop .4s ease-out forwards; background:#d4ffd4; color:#0a720a; padding:12px; border-radius:8px; margin-bottom:15px; font-weight:bold;">
        ✔ <?= htmlspecialchars($_SESSION['success']); ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>



            <div class="input-section">
                <form id="todoForm" method="post" class="todo-form">
                    <div class="input-wrapper">
                        <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="16"></line>
                            <line x1="8" y1="12" x2="16" y2="12"></line>
                        </svg>
                        <input 
                            type="text" 
                            name="texto"
                            id="todoInput" 
                            class="todo-input" 
                            placeholder="Adicione uma nova tarefa..."
                            autocomplete="off"
                            required
                        >
                    </div>
                    <button type="submit" class="btn-add">
                        <span>Adicionar</span>
                        <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </button>
                </form>

                <div class="filter-section">
<button class="filter-btn active" data-filter="all" id="btnAll">
    Todas
    <span class="filter-count"><?= $total ?></span>
</button>

<button class="filter-btn" data-filter="pending" id="btnPending">
    Pendentes
    <span class="filter-count"><?= $pendentes ?></span>
</button>

<button class="filter-btn" data-filter="completed" id="btnCompleted">
    Concluídas
    <span class="filter-count"><?= $concluidas ?></span>
</button>


                </div>
            </div>

            <div class="tasks-section">
                <div id="emptyState" class="empty-state <?= $total == 0 ? '' : 'hidden' ?>">
                    <svg class="empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 11l3 3L22 4"></path>
                        <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"></path>
                    </svg>
                    <h3>Nenhuma tarefa ainda</h3>
                    <p>Adicione sua primeira tarefa para começar a organizar seu dia!</p>
                </div>

                <ul id="todoList" class="todo-list">
    <?php
        $id_usuario = 1;
        $sql = $pdo->prepare("SELECT * FROM lista WHERE id_usuario = ? ORDER BY id DESC");
        $sql->execute([$id_usuario]);
        $tarefas = $sql->fetchAll(PDO::FETCH_ASSOC);

        foreach ($tarefas as $todo):
    ?>
    <li class="todo-item <?= $todo['concluido'] ? 'completed' : '' ?>" data-id="<?= $todo['id'] ?>">
        <div class="todo-checkbox">
            <input 
    type="checkbox" 
    <?= $todo['concluido'] ? 'checked' : '' ?> 
    onchange="handleToggleTodo(<?= $todo['id'] ?>, this)"
>

            <span class="checkbox-custom"></span>
        </div>

        <span class="todo-text"><?= htmlspecialchars($todo['texto']) ?></span>

        <div class="todo-actions">
            <button class="btn-edit" onclick="handleEditTodo(<?= $todo['id'] ?>, '<?= htmlspecialchars($todo['texto'], ENT_QUOTES) ?>')">
    ✏️
</button>

            <button class="btn-delete" onclick="handleDeleteTodo(<?= $todo['id'] ?>)">
                🗑️
            </button>
        </div>
    </li>

    <?php endforeach; ?>
</ul>

            </div>
        </main>

        <footer class="footer">
            <button id="clearCompleted" class="btn-clear">
                <svg class="btn-clear-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"></polyline>
                    <path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"></path>
                </svg>
                Limpar Concluídas
            </button>
        </footer>
    </div>
    <script>
    setTimeout(() => {
        const alert = document.getElementById('alert');
        if (alert) {
            alert.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => alert.remove(), 500);
        }
    }, 3000);
</script>
<script>
function handleToggleTodo(id) {
    window.location.href = "index.php?action=toggle&id=" + id;
}
</script>

<script>
    function handleDeleteTodo(id) {
    if (confirm("Tem certeza que deseja excluir esta tarefa?")) {
        window.location.href = "index.php?action=delete&id=" + id;
    }
}

</script>

<script>
function handleEditTodo(id, textoAtual) {
    const novoTexto = prompt("Editar tarefa:", textoAtual);

    if (novoTexto !== null && novoTexto.trim() !== "") {
        // Enviar para o PHP via URL
        window.location.href = "index.php?action=edit&id=" + id + "&texto=" + encodeURIComponent(novoTexto);
    }
}

</script>

<script>
document.querySelectorAll(".filter-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const filtro = btn.getAttribute("data-filter");

        // remover classe active de todos
        document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));

        // adicionar active no button clicado
        btn.classList.add("active");

        // pegar todas as tarefas
        const tarefas = document.querySelectorAll(".todo-item");

        tarefas.forEach(tarefa => {
            const isCompleted = tarefa.classList.contains("completed");

            tarefa.style.display =
                (filtro === "all") ||
                (filtro === "pending" && !isCompleted) ||
                (filtro === "completed" && isCompleted)
                ? "flex"
                : "none";
        });

        // esconder ou mostrar o empty state
        updateEmptyState();
    });
});

function updateEmptyState() {
    const emptyState = document.getElementById("emptyState");
    const visibleTasks = [...document.querySelectorAll(".todo-item")]
        .filter(t => t.style.display !== "none");

    emptyState.classList.toggle("hidden", visibleTasks.length > 0);
}

document.querySelectorAll(".filter-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const filtro = btn.getAttribute("data-filter");

        // remover classe active de todos
        document.querySelectorAll(".filter-btn").forEach(b => b.classList.remove("active"));

        // adicionar active no button clicado
        btn.classList.add("active");

        // pegar todas as tarefas
        const tarefas = document.querySelectorAll(".todo-item");

        tarefas.forEach(tarefa => {
            const isCompleted = tarefa.classList.contains("completed");

            tarefa.style.display =
                (filtro === "all") ||
                (filtro === "pending" && !isCompleted) ||
                (filtro === "completed" && isCompleted)
                ? "flex"
                : "none";
        });

        // esconder ou mostrar o empty state
        updateEmptyState();
    });
});

</script>
</body>
</html>
