<?php $__env->startSection('title', 'Role Assignment - Employee Onboarding Tool'); ?>
<?php $__env->startSection('page-title', 'Role Assignment'); ?>

<?php $__env->startPush('styles'); ?>
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --light-bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --border-radius: 12px;
        }

        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .main-container {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.95) 100%);
            backdrop-filter: blur(15px);
            border-radius: var(--border-radius);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1), 0 8px 16px rgba(0, 0, 0, 0.06);
            margin: 2rem auto;
            max-width: 1400px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .page-header {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 50%, #f1f5f9 100%);
            color: #334155;
            padding: 2rem;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            margin-bottom: 0;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.1) 0%, transparent 50%, rgba(255, 255, 255, 0.1) 100%);
            pointer-events: none;
        }

        .page-header > * {
            position: relative;
            z-index: 1;
        }

        .page-header h1 {
            font-weight: 700;
            font-size: 2rem;
            margin: 0;
        }

        .page-header .subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }

        .sync-btn {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 50%, #cbd5e1 100%);
            border: 2px solid #94a3b8;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.4s ease;
            box-shadow: 0 4px 12px rgba(148, 163, 184, 0.2), 0 2px 6px rgba(203, 213, 225, 0.3);
            position: relative;
            overflow: hidden;
            color: #475569;
            text-shadow: none;
        }

        .sync-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .sync-btn:hover::before {
            left: 100%;
        }

        .sync-btn:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 20px rgba(148, 163, 184, 0.3), 0 4px 12px rgba(203, 213, 225, 0.4);
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #cbd5e1 100%);
            border-color: #64748b;
            color: #334155;
        }

        .sync-btn:active {
            transform: translateY(-1px) scale(1.02);
        }

        .filter-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(248, 250, 252, 0.9) 100%);
            padding: 1.5rem;
            border-radius: var(--border-radius);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08), 0 4px 12px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .filter-section h5 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .form-select, .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-1px);
        }

        .btn-outline-secondary {
            border: 2px solid var(--secondary-color);
            color: var(--secondary-color);
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-secondary:hover {
            background: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .table-container {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.95) 100%);
            border-radius: var(--border-radius);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1), 0 6px 15px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            overflow-x: auto;
        }

        .table-header {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 50%, #cbd5e1 100%);
            color: #334155;
            padding: 1.5rem;
            margin: 0;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid #cbd5e1;
        }

        .table-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.1) 0%, transparent 50%, rgba(255, 255, 255, 0.1) 100%);
            pointer-events: none;
        }

        .table-header > * {
            position: relative;
            z-index: 1;
        }

        .table-header h5 {
            margin: 0;
            font-weight: 600;
            font-size: 1.25rem;
        }

        .table-responsive {
            max-height: 70vh;
            overflow-y: auto;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            margin: 0;
            table-layout: fixed;
            width: 100%;
        }

        .table thead th {
            background: #f8fafc;
            color: #374151;
            font-weight: 600;
            border: none;
            padding: 0.75rem 0.5rem;
            position: sticky;
            top: 0;
            z-index: 10;
            font-size: 0.875rem;
        }

        .table tbody tr {
            transition: all 0.2s ease;
        }

        .table tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 0.75rem 0.5rem;
            border: none;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: middle;
            font-size: 0.875rem;
        }

        .badge {
            padding: 0.375rem 0.5rem;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.75rem;
        }

        .badge.bg-success {
            background: var(--success-color) !important;
        }

        .badge.bg-warning {
            background: var(--warning-color) !important;
        }

        .badge.bg-info {
            background: var(--primary-color) !important;
        }

        .badge.bg-secondary {
            background: var(--secondary-color) !important;
        }

        .role-dropdown {
            min-width: 150px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 0.375rem 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }

        .role-dropdown:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .save-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s ease;
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4), 0 4px 12px rgba(5, 150, 105, 0.3);
            position: relative;
            overflow: hidden;
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .save-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .save-btn:hover::before {
            left: 100%;
        }

        .save-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.5), 0 8px 20px rgba(5, 150, 105, 0.4);
            background: linear-gradient(135deg, #34d399 0%, #10b981 50%, #059669 100%);
        }

        .save-btn:active {
            transform: translateY(-1px) scale(1.02);
        }

        /* Responsive optimizations */
        @media (max-width: 1200px) {
            .table thead th,
            .table tbody td {
                padding: 0.5rem 0.375rem;
                font-size: 0.8rem;
            }
            
            .role-dropdown {
                min-width: 120px;
                font-size: 0.8rem;
            }
            
            .badge {
                font-size: 0.7rem;
                padding: 0.25rem 0.375rem;
            }
        }

        @media (max-width: 768px) {
            .table thead th,
            .table tbody td {
                padding: 0.375rem 0.25rem;
                font-size: 0.75rem;
            }
            
            .role-dropdown {
                min-width: 100px;
                font-size: 0.75rem;
            }
            
            .badge {
                font-size: 0.65rem;
                padding: 0.2rem 0.3rem;
            }
        }

        .alert {
            border: none;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
        }

        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--secondary-color);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .pagination {
            justify-content: center;
            margin-top: 2rem;
            gap: 0.5rem;
        }

        .pagination .page-item {
            margin: 0;
        }

        .pagination .page-link {
            border: 2px solid #e2e8f0;
            color: var(--primary-color);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            background: white;
            font-weight: 500;
            min-width: 44px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .pagination .page-link:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary-color), #6366f1);
            border-color: var(--primary-color);
            color: white;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .pagination .page-item.disabled .page-link {
            background: #f8fafc;
            border-color: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .pagination .page-item.disabled .page-link:hover {
            transform: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .pagination-nav {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
        }

        .pagination-info {
            font-size: 0.875rem;
            color: var(--secondary-color);
            font-weight: 500;
        }

        .stats-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            text-align: center;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .stats-label {
            color: var(--secondary-color);
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .main-container {
                margin: 1rem;
                border-radius: 8px;
            }
            
            .page-header {
                padding: 1.5rem;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
            
            .table-responsive {
                max-height: 60vh;
            }
            
            .role-dropdown {
                min-width: 150px;
            }
            
            .filter-section .row.g-3 > div {
                margin-bottom: 1rem;
            }
            
            .filter-section .col-md-1 {
                flex: 0 0 100%;
                max-width: 100%;
            }
        }
    </style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="main-container">
        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="fas fa-users-cog me-3"></i>Role Assignment</h1>
                    <div class="subtitle">Manage employee roles and permissions</div>
                </div>
                <button type="button" class="sync-btn" onclick="triggerSync()">
                    <i class="fas fa-sync-alt me-2"></i>Sync from HEADS API
                </button>
            </div>
        </div>

        <div class="p-4">
            <!-- Alerts -->
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <!-- Filter Section -->
            <div class="filter-section">
                <h5><i class="fas fa-filter me-2"></i>Filter Users</h5>
                <form method="GET" action="<?php echo e(route('admin.roles.index')); ?>" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Search by name..." value="<?php echo e(request('name')); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($status); ?>" <?php echo e(request('status', 'Active') == $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Branch</label>
                        <select class="form-select" name="branch">
                            <option value="">All Branches</option>
                            <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($branch); ?>" <?php echo e(request('branch') == $branch ? 'selected' : ''); ?>><?php echo e($branch); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Designation</label>
                        <select class="form-select" name="designation">
                            <option value="">All Designations</option>
                            <?php $__currentLoopData = $designations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $designation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($designation); ?>" <?php echo e(request('designation') == $designation ? 'selected' : ''); ?>><?php echo e($designation); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Practice</label>
                        <select class="form-select" name="practise">
                            <option value="">All Practices</option>
                            <?php $__currentLoopData = $practices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $practise): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($practise); ?>" <?php echo e(request('practise') == $practise ? 'selected' : ''); ?>><?php echo e($practise); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button class="btn btn-primary me-2" type="submit">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                    </div>
                </form>
                <div class="row mt-2">
                    <div class="col-12">
                        <a href="<?php echo e(route('admin.roles.index')); ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-times me-1"></i>Clear All Filters
                        </a>
                        <?php if(request()->hasAny(['name', 'status', 'branch', 'designation', 'practise'])): ?>
                            <span class="text-muted ms-3">
                                <i class="fas fa-info-circle me-1"></i>
                                Showing <?php echo e($users->total()); ?> user(s) with current filters
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Role Assignment Form -->
            <form method="POST" action="<?php echo e(route('admin.roles.update')); ?>">
                <?php echo csrf_field(); ?>
                <div class="table-container">
                    <div class="table-header">
                        <h5><i class="fas fa-users me-2"></i>Users (<?php echo e($users->total()); ?> total)</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><i class="fas fa-user me-1"></i>Name</th>
                                    <th><i class="fas fa-envelope me-1"></i>Email</th>
                                    <th><i class="fas fa-id-badge me-1"></i>Emp Code</th>
                                    <th><i class="fas fa-briefcase me-1"></i>Designation</th>
                                    <th><i class="fas fa-building me-1"></i>Branch</th>
                                    <th><i class="fas fa-layer-group me-1"></i>Practice</th>
                                    <th><i class="fas fa-circle me-1"></i>Status</th>
                                    <th><i class="fas fa-edit me-1"></i>Assign Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td style="min-width: 120px;">
                                            <div class="fw-bold" style="font-size: 0.875rem;"><?php echo e($user->emp_name); ?></div>
                                            <small class="text-muted" style="font-size: 0.75rem;"><?php echo e($user->username); ?></small>
                                        </td>
                                        <td style="min-width: 150px; font-size: 0.875rem;"><?php echo e($user->email); ?></td>
                                        <td style="min-width: 80px;"><span class="badge bg-secondary"><?php echo e($user->emp_code); ?></span></td>
                                        <td style="min-width: 120px; font-size: 0.875rem;"><?php echo e($user->designation); ?></td>
                                        <td style="min-width: 100px; font-size: 0.875rem;"><?php echo e($user->branch); ?></td>
                                        <td style="min-width: 100px; font-size: 0.875rem;"><?php echo e($user->practise); ?></td>
                                        <td style="min-width: 80px;">
                                            <span class="badge <?php echo e($user->emp_status === 'Active' ? 'bg-success' : 'bg-warning'); ?>">
                                                <?php echo e($user->emp_status); ?>

                                            </span>
                                        </td>
                                        <td style="min-width: 150px;">
                                            <select name="user_roles[<?php echo e($user->id); ?>]" class="role-dropdown">
                                                <option value="">No Role</option>
                                                <?php $__currentLoopData = $availableRoles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <option value="<?php echo e($role); ?>" <?php echo e($user->role === $role ? 'selected' : ''); ?>><?php echo e($role); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="empty-state">
                                            <i class="fas fa-users"></i>
                                            <h5>No users found</h5>
                                            <p>Run the sync to populate user data from HEADS API</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if($users->hasPages()): ?>
                    <!-- Per Page Selection and Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <!-- Per Page Selection (Left) -->
                        <div class="d-flex align-items-center">
                            <label class="form-label me-3 mb-0">Show:</label>
                            <select class="form-select" style="width: auto;" onchange="changePerPage(this.value)">
                                <option value="20" <?php echo e($perPage == 20 ? 'selected' : ''); ?>>20 per page</option>
                                <option value="50" <?php echo e($perPage == 50 ? 'selected' : ''); ?>>50 per page</option>
                                <option value="100" <?php echo e($perPage == 100 ? 'selected' : ''); ?>>100 per page</option>
                            </select>
                        </div>
                        
                        <!-- Results Info (Right) -->
                        <div class="text-muted">
                            <small>
                                Showing <?php echo e($users->firstItem() ?? 0); ?> to <?php echo e($users->lastItem() ?? 0); ?> of <?php echo e($users->total()); ?> users
                            </small>
                        </div>
                    </div>
                    
                    <!-- Pagination Links (Centered) -->
                    <div class="d-flex justify-content-center mt-3">
                        <?php echo e($users->links('vendor.pagination.custom')); ?>

                    </div>
                <?php else: ?>
                    <!-- Per Page Selection for single page -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="d-flex align-items-center">
                            <label class="form-label me-3 mb-0">Show:</label>
                            <select class="form-select" style="width: auto;" onchange="changePerPage(this.value)">
                                <option value="20" <?php echo e($perPage == 20 ? 'selected' : ''); ?>>20 per page</option>
                                <option value="50" <?php echo e($perPage == 50 ? 'selected' : ''); ?>>50 per page</option>
                                <option value="100" <?php echo e($perPage == 100 ? 'selected' : ''); ?>>100 per page</option>
                            </select>
                        </div>
                        
                        <div class="text-muted">
                            <small>
                                Showing <?php echo e($users->firstItem() ?? 0); ?> to <?php echo e($users->lastItem() ?? 0); ?> of <?php echo e($users->total()); ?> users
                            </small>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <button type="submit" class="save-btn">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

<?php $__env->startPush('scripts'); ?>
<script>
    function triggerSync() {
        if (!confirm('Are you sure you want to sync data from HEADS API? This may take a few minutes.')) return;
        
        const btn = event.target.closest('button');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Syncing...';
        btn.disabled = true;

        fetch('/sync-heads', { 
            method: 'POST', 
            headers: { 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            } 
        })
        .then(r => r.json())
        .then(d => { 
            if (d.success) {
                alert('Sync completed successfully!');
                location.reload();
            } else {
                alert('Sync failed: ' + d.message);
            }
        })
        .catch(e => alert('Sync failed: ' + e.message))
        .finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    }

    function changePerPage(perPage) {
        // Get current URL parameters
        const url = new URL(window.location);
        const params = new URLSearchParams(url.search);
        
        // Update or add per_page parameter
        params.set('per_page', perPage);
        
        // Reset to first page when changing per page
        params.delete('page');
        
        // Redirect to new URL
        window.location.href = url.pathname + '?' + params.toString();
    }
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/eot/resources/views/admin/roles/index.blade.php ENDPATH**/ ?>