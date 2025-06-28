<?php 
session_start(); 
include 'db.php'; // Aquí $conn es mysqli

// Obtener todas las secciones
$sql = "SELECT id, name FROM sections ORDER BY name ASC";
$result = $conn->query($sql);

$sections = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $sections[] = $row;
    }
}
?>

<?php include 'snippets/head' ?>
<?php include 'snippets/header' ?>
<h1 class="blueTitle">/Webs d'interès</h1>

<main>
    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Inici</a></li>
            <li class="breadcrumb-item"><a href="arxiu.php">Arxiu</a></li>
            <li class="breadcrumb-item active" aria-current="page">Webs d'interès</li>
        </ol>
    </nav>

    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
        <div style="margin: 1rem 0;">
            <div id="showFormBtn" class="fixed-action-btn" data-mdb-button-init data-mdb-ripple-init>
                <a class="btn btn-floating text-white btn-lg" data-mdb-button-init data-mdb-ripple-init style="background-color: var(--blue);">
                    <i class="fas fa-plus fa-2x" style="color: #000"></i>
                </a>
            </div>
        </div>

        <div id="messageBox" style="margin: 1rem 0;"></div>

        <form id="addLinkForm" class="p-4 styleBox" style="display: none; max-width: 500px; margin-bottom: 2rem;">
            <div class="mb-3">
                <label for="name" class="form-label">Nombre del enlace</label>
                <input type="text" id="name" name="name" class="form-control bg-dark" placeholder="Introduce el nombre" required>
            </div>

            <div class="mb-3">
                <label for="url" class="form-label">URL</label>
                <input type="url" id="url" name="url" class="form-control bg-dark" placeholder="https://..." required>
            </div>
            <div class="mb-3">
                <label for="section_id" class="form-label">Sección</label>
                <select id="section_id" name="section_id" class="form-select bg-dark" required>
                    <option value="" disabled selected>Elige una sección</option>
                    <?php foreach ($sections as $section): ?>
                        <option value="<?= $section['id'] ?>"><?= htmlspecialchars($section['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>


    <?php endif; ?>

    <div>
        <section class="websSection">
        <?php
            // Obtener links agrupados por sección (mysqli)
            $sql_links = "
                SELECT l.name, l.url, s.name AS section_name
                FROM links l
                JOIN sections s ON l.section_id = s.id
                ORDER BY s.name, l.name
            ";
            $res_links = $conn->query($sql_links);

            $currentSection = '';
            if ($res_links) {
                while ($link = $res_links->fetch_assoc()) {
                    if ($link['section_name'] !== $currentSection) {
                        if ($currentSection !== '') echo '</ul>';
                        $currentSection = $link['section_name'];
                        echo "<h2>" . htmlspecialchars($currentSection) . "</h2>";
                        echo '<ul class="webLinks">';
                    }
                    echo '<li><a href="' . htmlspecialchars($link['url']) . '" target="_blank">'
                        . htmlspecialchars($link['name']) . '</a></li>';
                }
                if ($currentSection !== '') echo '</ul>';
            }
        ?>
        </section>
    </div>
</main>

<?php include 'snippets/footer' ?>

<script>
    const btn = document.getElementById('showFormBtn');
    const form = document.getElementById('addLinkForm');

    btn.addEventListener('click', () => {
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';

            requestAnimationFrame(() => {
                form.style.opacity = '1';
                form.style.transform = 'scaleY(1)';
            });
        } else {
            form.style.opacity = '0';
            form.style.transform = 'scaleY(0.95)';

            form.addEventListener('transitionend', function hide() {
                form.style.display = 'none';
                form.removeEventListener('transitionend', hide);
            });
        }
    });

    document.getElementById('addLinkForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const messageBox = document.getElementById('messageBox');

        fetch('/admin/add_link.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                messageBox.innerHTML = `<p style="color:green;">✔ Enlace añadido correctamente</p>`;
                form.reset();
                // Podrías aquí actualizar dinámicamente la lista si quieres
            } else {
                messageBox.innerHTML = `<p style="color:red;">⚠ Error: ${data.error}</p>`;
            }
        })
        .catch(err => {
            console.error(err);
            messageBox.innerHTML = `<p style="color:red;">⚠ Error al enviar el formulario.</p>`;
        });
    });
</script>

<style>
#addLinkForm {
    opacity: 0;
    transform: scaleY(0.95);
    transition: opacity 0.3s ease, transform 0.3s ease;
}

#addLinkForm input::placeholder, #addLinkForm input, #addLinkForm select, #addLinkForm select option {
    color: var(--font)
}
</style>
