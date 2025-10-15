<?php $__env->startSection('title', 'Dashboard - Employee Onboarding Tool'); ?>
<?php $__env->startSection('page-title', 'Employee Dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    :root {
        --primary-blue: #3b82f6;
        --success-green: #10b981;
        --warning-orange: #f59e0b;
        --purple: #8b5cf6;
        --light-gray: #f8fafc;
        --medium-gray: #64748b;
        --dark-gray: #1e293b;
        --border-radius: 12px;
        --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .dashboard-container {
        background: var(--light-gray);
        min-height: 100vh;
        padding: 2rem;
    }

    .kpi-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .kpi-card.total-employees {
        border-left-color: var(--primary-blue);
    }

    .kpi-card.active-employees {
        border-left-color: var(--success-green);
    }

    .kpi-card.users-with-roles {
        border-left-color: var(--purple);
    }

    .kpi-card.designations {
        border-left-color: var(--warning-orange);
    }

    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        margin-bottom: 1rem;
    }

    .kpi-icon.blue {
        background: var(--primary-blue);
    }

    .kpi-icon.green {
        background: var(--success-green);
    }

    .kpi-icon.purple {
        background: var(--purple);
    }

    .kpi-icon.orange {
        background: var(--warning-orange);
    }

    .kpi-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-gray);
        margin-bottom: 0.5rem;
        line-height: 1;
    }

    .kpi-label {
        color: var(--medium-gray);
        font-weight: 500;
        font-size: 0.875rem;
        margin-bottom: 0.5rem;
    }

    .kpi-change {
        font-size: 0.75rem;
        font-weight: 500;
    }

    .kpi-change.positive {
        color: var(--success-green);
    }

    .kpi-change.neutral {
        color: var(--primary-blue);
    }

    .quick-actions-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        box-shadow: var(--card-shadow);
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--dark-gray);
        margin-bottom: 1.5rem;
    }

    .quick-action-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        color: white;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        margin-bottom: 0.75rem;
    }

    .quick-action-btn:hover {
        transform: translateX(4px);
        color: white;
        text-decoration: none;
    }

    .quick-action-btn.blue {
        background: var(--primary-blue);
    }

    .quick-action-btn.green {
        background: var(--success-green);
    }

    .quick-action-btn.gray {
        background: var(--medium-gray);
    }

    .quick-action-btn i {
        font-size: 1.125rem;
    }

    .recent-activities-section {
        background: white;
        border-radius: var(--border-radius);
        padding: 1.5rem;
        box-shadow: var(--card-shadow);
    }

    .activity-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: white;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .activity-icon.green {
        background: var(--success-green);
    }

    .activity-icon.blue {
        background: var(--primary-blue);
    }

    .activity-icon.orange {
        background: var(--warning-orange);
    }

    .activity-content {
        flex: 1;
    }

    .activity-description {
        font-weight: 500;
        color: var(--dark-gray);
        margin-bottom: 0.25rem;
    }

    .activity-time {
        font-size: 0.75rem;
        color: var(--medium-gray);
    }

    .view-all-link {
        color: var(--primary-blue);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .view-all-link:hover {
        text-decoration: underline;
        color: var(--primary-blue);
    }

    .empty-state {
        text-align: center;
        padding: 2rem;
        color: var(--medium-gray);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }
        
        .kpi-number {
            font-size: 2rem;
        }
        
        .quick-action-btn {
            padding: 0.875rem 1.25rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="dashboard-container">
    <!-- KPI Cards Row -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="kpi-card total-employees">
                <div class="kpi-icon blue">
                    <i class="fas fa-users"></i>
                </div>
                <div class="kpi-number"><?php echo e(number_format(\App\Models\User::count())); ?></div>
                <div class="kpi-label">Total Employees</div>
                <div class="kpi-change positive">+12% from last month</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="kpi-card active-employees">
                <div class="kpi-icon green">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="kpi-number"><?php echo e(number_format(\App\Models\User::where('emp_status', 'Active')->count())); ?></div>
                <div class="kpi-label">Active Employees</div>
                <div class="kpi-change positive"><?php echo e(number_format((\App\Models\User::where('emp_status', 'Active')->count() / max(\App\Models\User::count(), 1)) * 100, 1)); ?>% active rate</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="kpi-card users-with-roles">
                <div class="kpi-icon purple">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="kpi-number"><?php echo e(number_format(\App\Models\User::whereNotNull('role')->count())); ?></div>
                <div class="kpi-label">Users with Roles</div>
                <div class="kpi-change neutral"><?php echo e(number_format((\App\Models\User::whereNotNull('role')->count() / max(\App\Models\User::count(), 1)) * 100, 1)); ?>% assigned</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="kpi-card designations">
                <div class="kpi-icon orange">
                    <i class="fas fa-briefcase"></i>
                </div>
                <div class="kpi-number"><?php echo e(number_format(\App\Models\Designation::count())); ?></div>
                <div class="kpi-label">Designation Count</div>
                <div class="kpi-change neutral">Active positions</div>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Quick Actions and Recent Activities -->
    <div class="row">
        <?php if(session('auth_role') === 'Administrator' || session('auth_username') === 'admin'): ?>
            <!-- Quick Actions Section -->
            <div class="col-lg-6 mb-4">
                <div class="quick-actions-section">
                    <h3 class="section-title">Quick Actions</h3>
                    <a href="/admin/roles" class="quick-action-btn blue">
                        <div style="display: flex; align-items: center;">
                            <i class="fas fa-users-cog me-3"></i>
                            <span>Role Management</span>
                        </div>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#" onclick="triggerSync()" class="quick-action-btn green">
                        <div style="display: flex; align-items: center;">
                            <i class="fas fa-sync-alt me-3"></i>
                            <span>Sync Data</span>
                        </div>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="#" onclick="alert('Coming soon!')" class="quick-action-btn gray">
                        <div style="display: flex; align-items: center;">
                            <i class="fas fa-chart-bar me-3"></i>
                            <span>Generate Reports</span>
                        </div>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Recent Activities Section -->
        <div class="col-lg-<?php echo e(session('auth_role') === 'Administrator' || session('auth_username') === 'admin' ? '6' : '12'); ?>">
            <div class="recent-activities-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 class="section-title mb-0">Recent Activities</h3>
                    <a href="#" class="view-all-link">View All</a>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon green">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-description">New Employee Onboarded</div>
                        <div class="activity-time">2 hours ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon blue">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-description">Role Updated</div>
                        <div class="activity-time">5 hours ago</div>
                    </div>
                </div>
                
                <div class="activity-item">
                    <div class="activity-icon orange">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-description">Report Generated</div>
                        <div class="activity-time">1 day ago</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function triggerSync() {
    if (!confirm('Are you sure you want to sync data from HEADS API?')) return;
    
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
    .catch(e => alert('Sync failed: ' + e.message));
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/eot/resources/views/dashboard.blade.php ENDPATH**/ ?>