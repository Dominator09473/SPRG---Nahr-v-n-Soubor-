<?php
// [1] Kontrola velikosti souboru (max 1MB)
// [2] Omezit typ souboru (pouze PNG/JPEG)

if (isset($_FILES["soubor"])) {

    // --- Kontrola velikosti ---
    $maxSize = 1 * 1024 * 1024; // 1 MB
    if ($_FILES["soubor"]["size"] > $maxSize) {
        die("Soubor je příliš velký. Max 1 MB.");
    }

    // --- Kontrola typu ---
    $allowed = ["image/png", "image/jpeg"];
    if (!in_array($_FILES["soubor"]["type"], $allowed)) {
        die("Povolené jsou pouze PNG nebo JPEG soubory.");
    }

    // --- Získání informací ---
    $type = pathinfo($_FILES["soubor"]["name"], PATHINFO_EXTENSION);
    $lokace = $_FILES["soubor"]["tmp_name"];
    $nazev = trim($_POST["nazev_souboru"]);

    if ($nazev === "") {
        die("Musíš zadat název souboru.");
    }

    // --- Cesty ---
    $uploads = __DIR__ . '/uploads/';
    $new_file = $uploads . $nazev . "." . $type;

    // --- Uložení souboru ---
    move_uploaded_file($lokace, $new_file);
}
?>


<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload</title>
</head>

<body>
    <form action="" method="post" enctype="multipart/form-data">

        <label for="nazev_souboru">Pojmenování</label>
        <input type="text" name="nazev_souboru">

        <label for="soubor">Nahraj fotku</label>
        <input type="file" accept="image/png, image/jpeg" name="soubor">

        <input type="submit" value="Odeslat">

    </form>

    <h1>Nahrané</h1>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <?php
        $files = scandir(__DIR__ . "/uploads");
        foreach ($files as $i => $file) {
            if ($i < 2) continue; // přeskočí . a ..

            echo "<img style='border-radius: 3px; max-width: 30%' src='uploads/$file' />";
        }
        ?>
    </div>

</body>
</html>
