<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive To-Do List with Edit & Toggle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">✅ To-Do List</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-10">
            <div class="card shadow">
                <div class="card-body">
                    <h2 class="text-center mb-4">Manage Your Tasks</h2>

                    <!-- Add/Edit Task Form -->
                    <?php
                    $edit_mode = false;
                    $task_to_edit = "";

                    if (isset($_GET['edit'])) {
                        $edit_id = $_GET['edit'];
                        $edit_query = mysqli_query($conn, "SELECT * FROM tasks WHERE id=$edit_id");
                        if ($row = mysqli_fetch_assoc($edit_query)) {
                            $edit_mode = true;
                            $task_to_edit = $row['task'];
                        }
                    }
                    ?>

                    <form method="POST" class="d-flex mb-4">
                        <input type="text" name="task" class="form-control me-2" placeholder="Enter your task" value="<?php echo $task_to_edit; ?>" required>
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
                            <button type="submit" name="update" class="btn btn-warning">Update</button>
                            <a href="index.php" class="btn btn-secondary ms-2">Cancel</a>
                        <?php else: ?>
                            <button type="submit" name="add" class="btn btn-primary">Add</button>
                        <?php endif; ?>
                    </form>

                    <?php
                    // Add Task
                    if (isset($_POST['add'])) {
                        $task = mysqli_real_escape_string($conn, $_POST['task']);
                        mysqli_query($conn, "INSERT INTO tasks (task) VALUES ('$task')");
                        header("Location: index.php");
                    }

                    // Update Task
                    if (isset($_POST['update'])) {
                        $id = $_POST['id'];
                        $task = mysqli_real_escape_string($conn, $_POST['task']);
                        mysqli_query($conn, "UPDATE tasks SET task='$task' WHERE id=$id");
                        header("Location: index.php");
                    }

                    // Delete Task
                    if (isset($_GET['delete'])) {
                        $id = $_GET['delete'];
                        mysqli_query($conn, "DELETE FROM tasks WHERE id=$id");
                        header("Location: index.php");
                    }

                    // Toggle Complete/Incomplete
                    if (isset($_GET['toggle'])) {
                        $id = $_GET['toggle'];
                        $current_status = $_GET['status'];
                        $new_status = ($current_status === 'pending') ? 'completed' : 'pending';
                        mysqli_query($conn, "UPDATE tasks SET status='$new_status' WHERE id=$id");
                        header("Location: index.php");
                    }
                    ?>

                    <!-- Task List -->
                    <table class="table table-bordered table-hover text-center mt-3">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Task</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $result = mysqli_query($conn, "SELECT * FROM tasks");
                            if (mysqli_num_rows($result) > 0) {
                                $i = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $status_badge = ($row['status'] == 'completed') 
                                        ? "<span class='badge bg-success'>Completed</span>" 
                                        : "<span class='badge bg-warning text-dark'>Pending</span>";
                                    
                                    echo "<tr>
                                        <td>{$i}</td>
                                        <td>{$row['task']}</td>
                                        <td>$status_badge</td>
                                        <td>
                                            <a href='?toggle={$row['id']}&status={$row['status']}' class='btn btn-info btn-sm'>Toggle</a>
                                            <a href='?edit={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                            <a href='?delete={$row['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this task?');\">Delete</a>
                                        </td>
                                    </tr>";
                                    $i++;
                                }
                            } else {
                                echo "<tr><td colspan='4'>No tasks added yet.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
