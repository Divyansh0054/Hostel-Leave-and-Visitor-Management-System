<?php session_start(); ?>

<h2>Add Visitor</h2>

<form action="../backend/add_visitor.php" method="POST">
    <input type="text" name="name" placeholder="Visitor Name" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>
    <input type="text" name="purpose" placeholder="Purpose"><br><br>

    <button type="submit">Add Visitor</button>
</form>

<a href="student.php">Back</a>