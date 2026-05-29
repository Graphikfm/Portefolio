
<!-- ///////////////////// Création de la page projet avec "archive-" pour identifier les posts liés au cpt projets 6>  'rewrite' => ['slug' => 'projets'], //////////////////// -->


<?php get_header(); ?>
<section class="section-projets">
    <div class="container2">
        <div class="container_mini-nav">
            <h1>Mes projets</h1>
                <span></span>

            <!-- BOUTONS -->
            <div class="filters">
                <button data-filter="professionnel" class="active">Pro</button>
                <button data-filter="formation">Formation</button>
            </div>
        </div>
        <!-- PROJETS -->
        <div class="grid-projets">

            <?php while(have_posts()) : the_post(); ?>

                <?php
                $terms = get_the_terms(get_the_ID(), 'contexte_projet');
                $classes = '';

                if ($terms) {
                    foreach ($terms as $term) {
                        $classes .= $term->slug . ' ';
                    }
                }
                ?>

                <div class="card <?php echo $classes; ?>">

                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium'); ?>
                        <h2><?php the_title(); ?></h2>
                    </a>

                </div>

            <?php endwhile; ?>

        </div>

    </div>
</section>

<script>

function applyFilter(filter) {

    document.querySelectorAll('.card').forEach(card => {

        if(card.classList.contains(filter)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }

    });

}

document.querySelectorAll('.filters button').forEach(btn => {

    btn.addEventListener('click', function() {

        document.querySelectorAll('.filters button')
            .forEach(b => b.classList.remove('active'));

        this.classList.add('active');

        let filter = this.dataset.filter;

        applyFilter(filter);

    });

});

// FILTRE PAR DÉFAUT AU CHARGEMENT
applyFilter('professionnel');

</script>

<?php get_footer(); ?>