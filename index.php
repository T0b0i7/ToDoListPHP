<?php
include 'includes/functions.php';
include 'templates/header.php';

$tasks = getTasks($conn);
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form id="addTaskForm" class="input-group mb-4 shadow-sm">
                <input type="text" class="form-control form-control-lg" 
                       placeholder="✨ Écris ta super tâche ici..." 
                       name="task" required>
                <button class="btn btn-primary px-4" type="submit">
                    <i class="fas fa-wand-magic-sparkles me-2"></i>Créer
                </button>
            </form>

            <div class="card shadow-sm">
                <ul class="list-group list-group-flush" id="taskList">
                    <?php while($task = $tasks->fetch_assoc()): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3" id="task-<?php echo $task['id']; ?>">
                            <span class="task-title <?php echo $task['status'] == 'completed' ? 'text-decoration-line-through' : ''; ?>">
                                <?php echo htmlspecialchars($task['title']); ?>
                            </span>
                            <div class="btn-group">
                                <button class="btn btn-outline-success btn-sm btn-complete" onclick="updateTask(<?php echo $task['id']; ?>, 'completed')" <?php echo $task['status'] == 'completed' ? 'style="display: none;"' : ''; ?>>
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-outline-warning btn-sm" onclick="editTask(<?php echo $task['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" onclick="deleteTask(<?php echo $task['id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.5.1/dist/confetti.browser.min.js"></script>

<?php include 'templates/footer.php'; ?>
