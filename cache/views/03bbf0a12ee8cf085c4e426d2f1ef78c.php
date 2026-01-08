<?php $__env->startSection('content'); ?>
    <h1>Add Student</h1>
    <form method="post" action="?page=store">
        <p>
            <label>Name<br>
                <input type="text" name="name" required>
            </label>
        </p>
        <p>
            <label>Email<br>
                <input type="email" name="email" required>
            </label>
        </p>
        <p>
            <label>Course<br>
                <input type="text" name="course" required>
            </label>
        </p>
        <p>
            <button type="submit">Save</button>
            <a href="?page=index">Cancel</a>
        </p>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/piyushrauniyar/Desktop/week8/app/views/students/create.blade.php ENDPATH**/ ?>