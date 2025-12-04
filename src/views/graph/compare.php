<section class="container">
    <div class="stations-container">
        <div class="station-details">
            <h1 class="station-info-title"><?= htmlspecialchars($selected1->getName()) ?></h1>
            <p>Id: <?= htmlspecialchars($selected1->getId()) ?></p>
            <p>Nom: <?= htmlspecialchars($selected1->getName()) ?></p>
            <p>Code: <?= htmlspecialchars($selected1->getCode()) ?></p>
            <p>Commune: <?= htmlspecialchars($selected1->getCityName()) ?></p>
            <p>Département: <?= htmlspecialchars($selected1->getDepartmentName()) ?></p>
            <p>Région: <?= htmlspecialchars($selected1->getRegionName()) ?></p>
            <p>EPCI: <?= htmlspecialchars($selected1->getEpciName()) ?></p>
        </div>

        <div class="station-details">
            <h1 class="station-info-title"><?= htmlspecialchars($selected2->getName()) ?></h1>
            <p>Id: <?= htmlspecialchars($selected2->getId()) ?></p>
            <p>Nom: <?= htmlspecialchars($selected2->getName()) ?></p>
            <p>Code: <?= htmlspecialchars($selected2->getCode()) ?></p>
            <p>Commune: <?= htmlspecialchars($selected2->getCityName()) ?></p>
            <p>Département: <?= htmlspecialchars($selected2->getDepartmentName()) ?></p>
            <p>Région: <?= htmlspecialchars($selected2->getRegionName()) ?></p>
            <p>EPCI: <?= htmlspecialchars($selected2->getEpciName()) ?></p>
        </div>
    </div>

    <form id="form" class="station-form" method="post" action="/graph/compare#form">
        <div class="date-inputs">
            <label>
                Date de début:
                <input type="date" name="from" value="<?= htmlspecialchars($from) ?>"
                    <?php if(isset($min) && $min != null) echo 'min="' . $min . '"' ?>
                    <?php if(isset($max) && $max != null) echo 'max="' . $max . '"' ?>
                >
            </label>
            <label>
                Date de fin:
                <input type="date" name="to" value="<?= htmlspecialchars($to) ?>"
                    <?php if(isset($min) && $min != null) echo 'min="' . $min . '"' ?>
                    <?php if(isset($max) && $max != null) echo 'max="' . $max . '"' ?>
                >
            </label>
        </div>
        <label>
            Type de mesure:
            <select name="measure">
                <?php foreach ($measures as $measure): ?>
                    <option value="<?= htmlspecialchars($measure->getCode()) ?>"
                        <?= $measure->getCode() === $selectedMeasure ? 'selected' : '' ?>>
                        <?= htmlspecialchars($measure->getName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <input type="hidden" name="station1" value="<?= $selected1->getId() ?>">
        <input type="hidden" name="station2" value="<?= $selected2->getId() ?>">
        <button type="submit">Comparer</button>
    </form>

    <form id="export-form" method="post" action="export.php">
        <label for="export-type">Exporter en :</label>
        <select name="format" id="export-type">
            <option value="json">JSON</option>
            <option value="csv">CSV</option>
        </select>
        <input type="hidden" name="data" id="export-data">
        <input type="hidden" name="station1" value="<?= htmlspecialchars($selected1->getId()) ?>">
        <input type="hidden" name="station2" value="<?= htmlspecialchars($selected2->getId()) ?>">
        <input type="hidden" name="from" value="<?= htmlspecialchars($from) ?>">
        <input type="hidden" name="to" value="<?= htmlspecialchars($to) ?>">
        <input type="hidden" name="measure" value="<?= htmlspecialchars($selectedMeasure) ?>">
        <button type="submit">Exporter</button>
    </form>

    <script>
    document.getElementById('export-form').addEventListener('submit', function (event) {
        event.preventDefault(); // Empêche l'envoi normal du formulaire

        let dataToExport = [];

        // Sélectionner les données affichées dans la comparaison
        document.querySelectorAll('.station-details').forEach(station => {
            let stationData = {};
            station.querySelectorAll('p').forEach(p => {
                let keyValue = p.innerText.split(':');
                if (keyValue.length === 2) {
                    stationData[keyValue[0].trim()] = keyValue[1].trim();
                }
            });
            dataToExport.push(stationData);
        });

        console.log("Données envoyées :", dataToExport); // DEBUG
        document.getElementById('export-data').value = JSON.stringify(dataToExport);

        this.submit();
    });
    </script>

    <div class="graph-container">
        <?php
            $script = true;
            foreach ($graphs as $graph) {
                $graph->draw(inject: $script, class: "measure-graph");
                if ($script)
                    $script = false;
            }
        ?>
    </div>
</section>
