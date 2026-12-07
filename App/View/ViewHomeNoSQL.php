<?php

namespace View;

class ViewHomeNoSQL extends View {
    //ATTRIBUT

    //CONSTRUCTOR


    //GETTER ET SETTER


    //METHODS
    public function launchBuffer(): self {
        ob_start();
        $files = $this->getData() ?? [];
?>

<main aria-label="menu principal">
    <div id="head_main">
        <h3>Bienvenue Rafaël</h3>
        <form method="GET" action="search">
            <input aria-label="rechercher" type="text" name="recherche" id="recherche" placeholder="Recherche">
        </form>
    </div>
    <div id="files_container">
    <?php
        foreach($files as $row) {
            $url = htmlspecialchars((string) $row['url'], ENT_QUOTES);
            $name = htmlspecialchars((string) $row['name'], ENT_QUOTES);
    ?>
            <a aria-label="accéder au document" href="<?= $url ?>"><div><img class="pdf" src="./assets/img/logo_pdf.svg" alt="logo document pdf"><p><?= $name ?></p></div><button aria-label="options du document" ><img src="./assets/img/menu_kebab.svg" alt="logo menu kebab"></button></a>
    <?php
        }
    ?>
    </div>
    <div id="conteneur_bouton_plus">
        <button aria-label="ajouter un document"><img id= "bouton_plus" src="./assets/img/logo_plus.svg" alt="bouton plus"></button>
    </div>

</main>

<?php
        $this->setBuffer(ob_get_clean());
        return $this;
    }
}