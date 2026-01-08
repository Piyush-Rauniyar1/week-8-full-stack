<?php $__env->startSection('content'); ?>
    <h1>Students</h1>
    <p><a class="button" href="?page=create">Add New Student</a></p>

    <?php if(count($students) === 0): ?>
        <p class="muted">No students found.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($student['id']); ?></td>
                    <td><?php echo e($student['name']); ?></td>
                    <td><?php echo e($student['email']); ?></td>
                    <td><?php echo e($student['course']); ?></td>
                    <td>
                        <a href="?page=edit&id=<?php echo e($student['id']); ?>">Edit</a>
                        |
                        <a href="?page=delete&id=<?php echo e($student['id']); ?>" onclick="return confirm('Delete this student?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/piyushrauniyar/Desktop/week8/app/views/students/index.blade.php ENDPATH**/ ?>