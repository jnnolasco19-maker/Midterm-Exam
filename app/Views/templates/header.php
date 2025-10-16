<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'LMS System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .btn-primary { background-color: #6f42c1; border-color: #6f42c1; }
        .btn-primary:hover { background-color: #5a32a3; border-color: #5a32a3; }
        .card-header { background-color: #f3e5f5; border-color: #d1b3e0; }
        .alert-info { background-color: #e2d9f3; border-color: #c3a6d8; color: #4a2c6a; }
        .alert-danger { background-color: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .card { border-color: #d1b3e0; }
        .badge.bg-secondary { background-color: #8e44ad !important; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #6f42c1;">
        <div class="container">
            <a class="navbar-brand" href="<?php 
                $role = session()->get('role');
                echo $role === 'admin' ? base_url('admin/dashboard') : 
                     ($role === 'teacher' ? base_url('teacher/dashboard') : base_url('announcements'));
            ?>">
                <i class="bi bi-mortarboard"></i> LMS System
            </a>
            
            <?php if (session()->get('isLoggedIn')): ?>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <?php if (session()->get('role') !== 'student'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php 
                                $role = session()->get('role');
                                echo $role === 'admin' ? base_url('admin/dashboard') : base_url('teacher/dashboard');
                            ?>">
                                <i class="bi bi-house"></i> Dashboard
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('announcements') ?>">
                                <i class="bi bi-megaphone"></i> Announcements
                            </a>
                        </li>
                        
                        <?php if (session()->get('role') === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-people"></i> Manage Users</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-gear"></i> System Settings</a>
                            </li>
                        <?php elseif (session()->get('role') === 'teacher'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-book"></i> My Courses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-clipboard-check"></i> Grades</a>
                            </li>
                        <?php elseif (session()->get('role') === 'student'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-journal-bookmark"></i> My Courses</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#"><i class="bi bi-file-earmark-text"></i> Assignments</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                    
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?= session()->get('username') ?>
                                <span class="badge bg-secondary"><?= ucfirst(session()->get('role')) ?></span>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="container mt-4">