<?php include __DIR__ . '/header.php'; ?>

<h2>Student Records</h2>

<?php if (!empty($message)): ?>
    <p class="success"><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<a href="index.php?action=add" class="add-btn">+ Add Student</a>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Reg No</th>
        <th>Department</th>
        <th>Action</th>
    </tr>

    <?php foreach ($students as $row): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['registration_no']); ?></td>
            <td><?php echo htmlspecialchars($row['department']); ?></td>
            <td>
                <a class="edit-btn" href="index.php?action=edit&id=<?php echo urlencode($row['id']); ?>">Edit</a>
                <a class="delete-btn" href="index.php?action=delete&id=<?php echo urlencode($row['id']); ?>" onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<script>
function confirmDelete() {
    return confirm('Are you sure you want to delete this student?');
}
</script>

<?php include __DIR__ . '/footer.php'; ?>
