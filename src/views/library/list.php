<div class="mtq-container">
    <h2 class="mtq-title">Météothèques publiques</h2>

    <?php
        if(isset($flashMessages))
            foreach($flashMessages as $flashMessage)
                $flashMessage->draw();
    ?>

    <div class="mtq-scroll-container">
        <?php foreach ($publicLibraries as $library): ?>
            <div class="mtq-card" style="background-color: #<?php echo $library->getColor(); ?>">
                <div class="mtq-card-name"><?php echo htmlspecialchars($library->getName()); ?></div>
                <div class="mtq-card-date"><?php echo date('d/m/Y', strtotime($library->getCreation())) . " - " . $library->getUsername(); ?></div>
                <div class="mtq-card-stats">
                    Station(s) : <?php echo $library->getStationCount(); ?><br>
                    Mesure(s) : <?php echo $library->getMeasureCount(); ?>
                </div>
                <a href="/library/consult?library=<?php echo $library->getId(); ?>"><button class="mtq-btn-consulter" style="color: #<?php echo $library->getColor(); ?>">Consulter</button></a>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if($logged): ?>
        <h2 class="mtq-title">Mes météothèques
            <form action="/library/create" method="get" style="display:inline;">
                <button type="submit" class="mtq-btn-creer">Créer</button>
            </form>
        </h2>
        <div class="mtq-scroll-container">
            <?php foreach ($myRepositories as $library): ?>
                <div class="mtq-card" style="background-color: #<?php echo $library->getColor(); ?>">
                    <div class="mtq-card-name"><?php echo htmlspecialchars($library->getName()); ?></div>
                    <div class="mtq-card-date"><?php echo date('d/m/Y', strtotime($library->getCreation())); ?></div>
                    <div class="mtq-card-stats">
                        Station(s) : <?php echo $library->getStationCount(); ?><br>
                        Mesure(s) : <?php echo $library->getMeasureCount(); ?>
                    </div>
                    <a href="/library/edit?library=<?php echo $library->getId(); ?>"><button class="mtq-btn-consulter" style="color: #<?php echo $library->getColor(); ?>">Mettre à jour</button></a>
                    <a href="/library/update?library=<?php echo $library->getId(); ?>"><button class="mtq-btn-consulter" style="color: #<?php echo $library->getColor(); ?>">Éditer</button></a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if(!empty($recommandations)): ?>
            <h2 class="mtq-title">Recommendations</h2>
            <div class="mtq-scroll-container">
                <?php foreach ($recommandations as $recommandation): ?>
                    <div class="mtq-card" style="background-color: #<?php echo $library->getColor(); ?>">
                        <div class="mtq-card-name"><?php echo htmlspecialchars($recommandation->getName()); ?></div>
                        <div class="mtq-card-date"><?php echo date('d/m/Y', strtotime($recommandation->getCreation())); ?></div>
                        <div class="mtq-card-stats">
                            Station(s) : <?php echo $recommandation->getStationCount(); ?><br>
                            Mesure(s) : <?php echo $recommandation->getMeasureCount(); ?>
                        </div>
                        <a href="/library/consult?library=<?php echo $recommandation->getId(); ?>"><button class="mtq-btn-consulter" style="color: #<?php echo $library->getColor(); ?>">Consulter</button></a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>