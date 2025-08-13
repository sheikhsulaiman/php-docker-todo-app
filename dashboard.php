<?php
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$pdo = getDBConnection();
$userId = $_SESSION['user_id'];
$error = '';
$success = '';

// Pull flash message from session (if any)
if (!empty($_SESSION['flash']) && is_array($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    if (($flash['type'] ?? '') === 'success') {
        $success = $flash['message'] ?? '';
    } elseif (($flash['type'] ?? '') === 'error') {
        $error = $flash['message'] ?? '';
    }
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_todo':
                $title = trim($_POST['title'] ?? '');
                $description = trim($_POST['description'] ?? '');

                if ($title !== '') {
                    try {
                        $stmt = $pdo->prepare("INSERT INTO todos (user_id, title, description) VALUES (?, ?, ?)");
                        $stmt->execute([$userId, $title, $description]);
                        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Todo added successfully!'];
                    } catch (PDOException $e) {
                        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to add todo.'];
                    }
                } else {
                    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Todo title is required.'];
                }
                // PRG: Redirect to avoid form resubmission on reload
                header('Location: dashboard.php');
                exit;

            case 'toggle_todo':
                $todoId = $_POST['todo_id'] ?? null;
                if ($todoId) {
                    try {
                        $stmt = $pdo->prepare("UPDATE todos SET is_completed = NOT is_completed WHERE id = ? AND user_id = ?");
                        $stmt->execute([$todoId, $userId]);
                        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Todo updated.'];
                    } catch (PDOException $e) {
                        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to update todo.'];
                    }
                }
                header('Location: dashboard.php');
                exit;

            case 'delete_todo':
                $todoId = $_POST['todo_id'] ?? null;
                if ($todoId) {
                    try {
                        $stmt = $pdo->prepare("DELETE FROM todos WHERE id = ? AND user_id = ?");
                        $stmt->execute([$todoId, $userId]);
                        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Todo deleted successfully!'];
                    } catch (PDOException $e) {
                        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Failed to delete todo.'];
                    }
                }
                header('Location: dashboard.php');
                exit;
        }
    }
}

// Get todos
try {
    $stmt = $pdo->prepare("SELECT * FROM todos WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    $todos = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = 'Failed to load todos.';
    $todos = [];
}

$pageTitle = 'Dashboard - Todo App';
include 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['user_email']); ?>!</h2>
        <hr>
    </div>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Add New Todo
                </h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="add_todo">

                    <div class="mb-3">
                        <label for="title" class="form-label">Title *</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Todo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Your Todos (<?php echo count($todos); ?>)
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($todos)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No todos yet</h5>
                        <p class="text-muted">Add your first todo using the form on the left!</p>
                    </div>
                <?php else: ?>
                    <div class="list-group">
                        <?php foreach ($todos as $todo): ?>
                            <div class="list-group-item <?php echo $todo['is_completed'] ? 'list-group-item-success' : ''; ?>">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 <?php echo $todo['is_completed'] ? 'text-decoration-line-through' : ''; ?>">
                                            <?php echo htmlspecialchars($todo['title']); ?>
                                        </h6>
                                        <?php if ($todo['description']): ?>
                                            <p class="mb-1 text-muted <?php echo $todo['is_completed'] ? 'text-decoration-line-through' : ''; ?>">
                                                <?php echo htmlspecialchars($todo['description']); ?>
                                            </p>
                                        <?php endif; ?>
                                        <small class="text-muted">
                                            Created: <?php echo date('M j, Y g:i A', strtotime($todo['created_at'])); ?>
                                        </small>
                                    </div>
                                    <div class="btn-group-vertical ms-3">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="toggle_todo">
                                            <input type="hidden" name="todo_id" value="<?php echo $todo['id']; ?>">
                                            <button type="submit" class="btn btn-sm <?php echo $todo['is_completed'] ? 'btn-warning' : 'btn-success'; ?>">
                                                <i class="fas <?php echo $todo['is_completed'] ? 'fa-undo' : 'fa-check'; ?>"></i>
                                                <?php echo $todo['is_completed'] ? 'Undo' : 'Done'; ?>
                                            </button>
                                        </form>
                                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this todo?')">
                                            <input type="hidden" name="action" value="delete_todo">
                                            <input type="hidden" name="todo_id" value="<?php echo $todo['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>