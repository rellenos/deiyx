<?php 
session_start(); 
include 'db.php';

// Obtener todas las secciones
$sectionStmt = $pdo->query("SELECT id, name FROM sections ORDER BY name ASC");
$sections = $sectionStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'snippets/head' ?>
<?php include 'snippets/header' ?>
<h1 class="blueTitle">/Webs de interés</h1>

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
            <!-- <button id="showFormBtn" style="padding: 0.5rem 1rem; background-color: #28a745; color: white; border: none; border-radius: 4px;">Añadir</button> -->
            <!-- <button id="showFormBtn" type="button" class="btn btn-primary btn-rounded" data-mdb-ripple-init>Afegir</button> -->
            <div id="showFormBtn" class="fixed-action-btn" id="fixed1" data-mdb-button-init data-mdb-ripple-init>
                <a class="btn btn-floating text-white btn-lg" data-mdb-button-init data-mdb-ripple-init style="background-color: var(--blue);">
                    <i class="fas fa-plus fa-2x" style="color: #000"></i>
                </a>
            </div>
        </div>

        <div id="messageBox" style="margin: 1rem 0;"></div>

        <form id="addLinkForm" style="display: none; margin-bottom: 2rem; border: 1px solid #ccc; padding: 1rem; border-radius: 8px;">
            <label>Sección:<br>
                <select name="section_id" required>
                    <option value="" disabled selected>Elige una sección</option>
                    <?php foreach ($sections as $section): ?>
                        <option value="<?= $section['id'] ?>"><?= htmlspecialchars($section['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label><br><br>
            <label>Nombre del enlace:<br>
                <input type="text" name="name" required>
            </label><br><br>
            <label>URL:<br>
                <input type="url" name="url" required>
            </label><br><br>
            <button type="submit" style="background-color: #007bff; color: white; padding: 0.5rem 1rem; border: none; border-radius: 4px;">Guardar</button>
        </form>

    <?php endif; ?>

    <div>
        <section class="websSection">
        <?php
            // Obtener links agrupados por sección con join para obtener nombre de sección
            $stmt = $pdo->query("
                SELECT l.name, l.url, s.name AS section_name
                FROM links l
                JOIN sections s ON l.section_id = s.id
                ORDER BY s.name, l.name
            ");
            $links = $stmt->fetchAll();

            $currentSection = '';
            foreach ($links as $link) {
                if ($link['section_name'] !== $currentSection) {
                    if ($currentSection !== '') echo '</ul>';
                    $currentSection = $link['section_name'];
                    echo "<h2>" . htmlspecialchars($currentSection) . "</h2>";
                    echo '<ul class="webLinks">';
                }
                echo '<li><a href="' . htmlspecialchars($link['url']) . '" target="_blank">'
                    . htmlspecialchars($link['name']) . '</a></li>';
            }
            if (!empty($links)) echo '</ul>';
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

            // Esperar un frame para aplicar animación
            requestAnimationFrame(() => {
                form.style.opacity = '1';
                form.style.transform = 'scaleY(1)';
            });
        } else {
            // Ocultar con animación
            form.style.opacity = '0';
            form.style.transform = 'scaleY(0.95)';

            form.addEventListener('transitionend', function hide() {
                form.style.display = 'none';
                form.removeEventListener('transitionend', hide);
            });
        }
    });
</script>


<script>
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

                // Obtener nombre visible de la sección seleccionada para actualizar la lista dinámicamente
                const sectionName = form.querySelector('select[name="section_id"] option:checked').textContent.trim();
                const sectionId = `section-${sectionName.toLowerCase().replace(/\s+/g, '-')}`;
                let sectionBox = document.getElementById(sectionId);

                if (!sectionBox) {
                    sectionBox = document.createElement('div');
                    sectionBox.className = 'summaryBox';
                    sectionBox.id = sectionId;

                    const title = document.createElement('h1');
                    title.textContent = sectionName;
                    form.insertAdjacentElement('afterend', title);
                    title.insertAdjacentElement('afterend', sectionBox);
                }

                const a = document.createElement('a');
                a.href = formData.get('url');
                a.textContent = formData.get('name');
                a.target = "_blank";
                sectionBox.appendChild(a);

                form.reset();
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

#addLinkForm.showing {
    opacity: 1;
    transform: scaleY(1);
}


</style>
