<?php include __DIR__ . '/header.php'; ?>

<h2><?php echo htmlspecialchars($title); ?></h2>

<?php if (!empty($message)): ?>
    <p class="success"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST" action="index.php?action=<?php echo $formAction; ?>">
    <input type="text" name="name" placeholder="Student Name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
    <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
    <input type="text" name="registration_no" placeholder="Registration No" value="<?php echo htmlspecialchars($student['registration_no']); ?>" required>
    <input type="text" name="department" placeholder="Department" value="<?php echo htmlspecialchars($student['department']); ?>" required>

    <button type="submit"><?php echo htmlspecialchars($buttonText); ?></button>
</form>

<br><center><a href="index.php">Back</a></center>

<?php include __DIR__ . '/footer.php'; ?>
