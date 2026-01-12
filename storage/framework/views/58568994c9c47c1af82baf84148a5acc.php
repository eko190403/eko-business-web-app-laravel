<!DOCTYPE html>
<html>
<head>
    <title>Appointments Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-approved { color: green; }
        .status-pending { color: orange; }
        .status-canceled { color: red; }
    </style>
</head>
<body>
    <h1>Appointments Report</h1>
    <p>Generated on <?php echo e(date('F d, Y')); ?></p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Staff</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $appointments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $appointment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($appointment->id); ?></td>
                <td><?php echo e($appointment->user->name); ?></td>
                <td><?php echo e($appointment->staff->name ?? 'N/A'); ?></td>
                <td><?php echo e($appointment->date->format('M d, Y')); ?></td>
                <td><?php echo e($appointment->time); ?></td>
                <td class="status-<?php echo e($appointment->status); ?>"><?php echo e(ucfirst($appointment->status)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\eko\resources\views/exports/appointments-pdf.blade.php ENDPATH**/ ?>