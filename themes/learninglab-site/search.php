<?php
get_header();
?>

<div class="container-blog">
    <section class="container-inicial-blog">
        <h1>Exibindo resultados para "<?php echo esc_html(get_search_query()); ?>"</h1>
    </section>

    <?php
    
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

    if (have_posts()) :
        
        if ($paged == 1) :
            the_post();
            ?>
            <a href="<?php the_permalink(); ?>" class="conteiner-destaque">
                <?php get_template_part('template-parts/content', 'featured'); ?>
            </a>
            <?php
        endif;

        
        rewind_posts();

        
        ?>
        <section class="conteiner-conteudos">
            <?php
            $post_count = 0;
            while (have_posts()) : the_post();
                
                if ($paged == 1 && $post_count == 0) :
                    $post_count++;
                    continue;
                endif;
                ?>
                <a href="<?php the_permalink(); ?>" class="painel-blogs">
                    <?php get_template_part('template-parts/content', 'archive'); ?>
                </a>
                <?php
                $post_count++;
            endwhile;
            ?>
        </section>

    <?php
        
        the_posts_pagination(array(
            'mid_size' => 2,
            'prev_text' => __('&laquo; Anterior', 'textdomain'),
            'next_text' => __('Próximo &raquo;', 'textdomain'),
        ));
    else :
        $posts_page_id  = (int) get_option( 'page_for_posts' );
        $posts_page_url = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/' );

        get_template_part(
            'template-parts/content',
            'empty',
            array(
                'title'    => 'Nenhum resultado encontrado',
                'message'  => 'Tente fazer outra busca ou confira nossos posts mais recentes.',
                'cta_text' => $posts_page_id ? 'Ver posts recentes' : 'Voltar para o início',
                'cta_url'  => is_string( $posts_page_url ) ? $posts_page_url : '',
            )
        );
    endif;
    ?>
</div>


<?php
get_footer();
?>