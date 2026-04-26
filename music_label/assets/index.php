<?php
require_once '../config/db_config.php';


if (isset($_POST['add_artist'])) {
    $stmt = $pdo->prepare("INSERT INTO artists (artist_name, genre, date_signed) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['artist_name'], $_POST['genre'], $_POST['date_signed']]);
    header("Location: index.php");
    exit();
}

if (isset($_POST['add_album'])) {
    $stmt = $pdo->prepare("INSERT INTO albums (artist_id, album_title, release_year) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['artist_id'], $_POST['album_title'], $_POST['release_year']]);
    header("Location: index.php");
    exit();
}

if (isset($_POST['delete_album'])) {
    $stmt = $pdo->prepare("DELETE FROM albums WHERE album_id = ?");
    $stmt->execute([$_POST['album_id']]);
    header("Location: index.php");
    exit();
}

if (isset($_POST['update_album'])) {
    $stmt = $pdo->prepare("UPDATE albums SET album_title = ?, release_year = ? WHERE album_id = ?");
    $stmt->execute([$_POST['new_title'], $_POST['new_year'], $_POST['album_id']]);
    header("Location: index.php");
    exit();
}

$artists = $pdo->query("SELECT * FROM artists")->fetchAll();
$albums = $pdo->query("
    SELECT albums.album_id, albums.album_title, albums.release_year, artists.artist_name 
    FROM albums 
    JOIN artists ON albums.artist_id = artists.artist_id
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Label Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .form-container {
            margin-bottom: 20px;
        }

        fieldset {
            width: 300px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        input,
        select {
            margin-top: 5px;
            padding: 5px;
            width: 90%;
        }

        button {
            margin-top: 15px;
            padding: 5px 10px;
            cursor: pointer;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #ddd;
        }

        .inline-form {
            display: inline;
        }

        .small-input {
            width: 100px;
        }

        .tiny-input {
            width: 60px;
        }
    </style>
</head>

<body>

    <h2>Music Label Management System</h2>

    <div class="form-container">
        <fieldset>
            <legend>Add New Artist</legend>
            <form method="POST">
                <label>Artist Name:</label>
                <input type="text" name="artist_name" required>

                <label>Genre:</label>
                <input type="text" name="genre" required>

                <label>Date Signed:</label>
                <input type="date" name="date_signed" required>

                <button type="submit" name="add_artist">Add Artist</button>
            </form>
        </fieldset>

        <fieldset>
            <legend>Add New Album</legend>
            <form method="POST">
                <label>Select Artist:</label>
                <select name="artist_id" required>
                    <option value="">-- Choose an Artist --</option>
                    <?php foreach ($artists as $artist): ?>
                        <option value="<?= $artist['artist_id'] ?>"><?= htmlspecialchars($artist['artist_name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Album Title:</label>
                <input type="text" name="album_title" required>

                <label>Release Year:</label>
                <input type="number" name="release_year" required>

                <button type="submit" name="add_album">Add Album</button>
            </form>
        </fieldset>
    </div>

    <hr>

    <h3>Album Directory</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Album Title</th>
                <th>Artist</th>
                <th>Year</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($albums as $album): ?>
                <tr>
                    <td><?= $album['album_id'] ?></td>
                    <td><?= htmlspecialchars($album['album_title']) ?></td>
                    <td><?= htmlspecialchars($album['artist_name']) ?></td>
                    <td><?= $album['release_year'] ?></td>
                    <td>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="album_id" value="<?= $album['album_id'] ?>">
                            <input type="text" name="new_title" class="small-input"
                                value="<?= htmlspecialchars($album['album_title']) ?>" required>
                            <input type="number" name="new_year" class="tiny-input" value="<?= $album['release_year'] ?>"
                                required>
                            <button type="submit" name="update_album">Update</button>
                        </form>

                        <form method="POST" class="inline-form">
                            <input type="hidden" name="album_id" value="<?= $album['album_id'] ?>">
                            <button type="submit" name="delete_album"
                                onclick="return confirm('Are you sure you want to delete this?');">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($albums)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No albums found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>