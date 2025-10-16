<?= view('templates/header', ['title' => 'Dashboard']) ?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Welcome, <?= $user['username'] ?>!</h2>
            <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : ($user['role'] === 'teacher' ? 'warning' : 'info') ?> fs-6">
                <?= ucfirst($user['role']) ?>
            </span>
        </div>
    </div>
</div>

<?php if ($user['role'] === 'admin'): ?>
    <!-- Admin Dashboard -->
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?= $users_count ?></h4>
                            <p class="mb-0">Total Users</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>15</h4>
                            <p class="mb-0">Active Courses</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-book fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>8</h4>
                            <p class="mb-0">System Alerts</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-exclamation-triangle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-person-plus"></i> Recent Users</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_users as $recent_user): ?>
                                <tr>
                                    <td><?= $recent_user['username'] ?></td>
                                    <td><?= $recent_user['email'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $recent_user['role'] === 'admin' ? 'danger' : ($recent_user['role'] === 'teacher' ? 'warning' : 'info') ?>">
                                            <?= ucfirst($recent_user['role']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($recent_user['created_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($user['role'] === 'teacher'): ?>
    <!-- Teacher Dashboard -->
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>3</h4>
                            <p class="mb-0">My Courses</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-book fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?= $students_count ?></h4>
                            <p class="mb-0">My Students</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>12</h4>
                            <p class="mb-0">Pending Grades</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-clipboard-check fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-calendar-event"></i> Upcoming Classes</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Web Development - Section A</span>
                            <small class="text-muted">Today 2:00 PM</small>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Database Systems - Section B</span>
                            <small class="text-muted">Tomorrow 10:00 AM</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-file-earmark-text"></i> Recent Assignments</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <span>PHP Basics Assignment</span>
                            <small class="text-muted d-block">Due: Dec 15, 2024</small>
                        </div>
                        <div class="list-group-item">
                            <span>Database Design Project</span>
                            <small class="text-muted d-block">Due: Dec 20, 2024</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- Student Dashboard -->
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4><?= $courses_count ?></h4>
                            <p class="mb-0">Enrolled Courses</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-journal-bookmark fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>3</h4>
                            <p class="mb-0">Pending Assignments</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-file-earmark-text fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>85%</h4>
                            <p class="mb-0">Average Grade</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-trophy fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-calendar-event"></i> Today's Schedule</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Web Development</span>
                            <small class="text-muted">2:00 PM - 4:00 PM</small>
                        </div>
                        <div class="list-group-item d-flex justify-content-between">
                            <span>Database Systems</span>
                            <small class="text-muted">4:30 PM - 6:30 PM</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-exclamation-circle"></i> Upcoming Deadlines</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <span>PHP Assignment</span>
                            <small class="text-danger d-block">Due: Tomorrow</small>
                        </div>
                        <div class="list-group-item">
                            <span>Database Project</span>
                            <small class="text-warning d-block">Due: Dec 20, 2024</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?= view('templates/footer') ?>