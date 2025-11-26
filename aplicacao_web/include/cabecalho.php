<?php 
$id_usuario='1';
$buscar_usuario = $pdo->prepare("SELECT * FROM cadastro WHERE id_usuario = :id_usuario");
$buscar_usuario->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
$buscar_usuario->execute();
$buscar_usuario = $buscar_usuario->fetch(PDO::FETCH_ASSOC);

?>

<header class="header">
            <div class="header-top">
                <h1 class="title">
                    <svg class="icon-title" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 11l3 3L22 4"></path>
                        <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11"></path>
                    </svg>
                    Minhas Tarefas
                </h1>
                <div class="user-section">
                    <div class="user-info">
                        <div class="user-avatar">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </div>
                        <span class="user-name" id="userName"><?php echo $buscar_usuario['nome']; ?></span>
                    </div>
                </div>
            </div>
            <div class="header-content">
                <div class="stats">
                    <div class="stat-item">
                        <span class="stat-number" id="totalTasks"><?= $total ?></span>
                        <span class="stat-label">Total</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" id="completedTasks"><?= $concluidas ?></span>
                        <span class="stat-label">Concluídas</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" id="pendingTasks"><?= $pendentes ?></span>
                        <span class="stat-label">Pendentes</span>
                    </div>
                </div>
            </div>
        </header>