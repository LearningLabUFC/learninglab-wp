<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function add_custom_og_tags() {
    // Recupera o conteúdo consultado, independentemente do Loop global.
    $post_id = get_queried_object_id();

    // Imagem padrão: prioriza a configuração do Customizer.
    $default_image = get_theme_mod( 'og_default_image' );

    if ( ! is_string( $default_image ) || '' === trim( $default_image ) ) {
        $default_image = get_template_directory_uri() . '/assets/images/logo-colorida.png';
    }

    $default_image = esc_url( $default_image );

    if ( '' === $default_image ) {
        $default_image = esc_url(
            get_template_directory_uri() . '/assets/images/logo-colorida.png'
        );
    }

    $default_description = 'Laboratório de Ensino, Pesquisa, Extensão e Desenvolvimento de Tecnologias Alinhadas à Gestão do Conhecimento e Inovação em Processos de Software.';

    // Valores padrão para páginas sem conteúdo singular.
    $title       = get_bloginfo( 'name' );
    $description = trim( (string) get_bloginfo( 'description' ) );

    if ( '' === $description ) {
        $description = $default_description;
    }

    $image       = $default_image;
    $url         = home_url( '/' );
    $type        = 'website';

    $output_open_graph = false;

    // Página inicial e página do blog.
    if ( is_front_page() || is_home() ) {
        $title       = 'LearningLab - Projeto de extensão da UFC Campus Russas';
        $description = $default_description;

        if ( is_home() && ! is_front_page() ) {
            $posts_page_id  = (int) get_option( 'page_for_posts' );
            $posts_page_url = $posts_page_id ? get_permalink( $posts_page_id ) : '';

            if ( $posts_page_url ) {
                $url = $posts_page_url;
            }
        }

        $output_open_graph = true;

    // Posts, páginas e todos os CPTs.
    } elseif ( is_singular() && $post_id ) {
        $title = get_the_title( $post_id );

        if ( post_password_required( $post_id ) ) {
            $description = trim( (string) get_bloginfo( 'description' ) );
        } else {
            $raw_excerpt = trim( (string) get_post_field( 'post_excerpt', $post_id ) );

            if ( '' !== $raw_excerpt ) {
                $description = wp_trim_words(
                    wp_strip_all_tags( $raw_excerpt ),
                    30,
                    '...'
                );
            } else {
                $content = (string) get_post_field( 'post_content', $post_id );
                $content = strip_shortcodes( $content );

                $description = wp_trim_words(
                    wp_strip_all_tags( $content ),
                    30,
                    '...'
                );
            }
        }

        // Fallback final para a descrição do site ou descrição padrão do laboratório.
        if ( '' === trim( $description ) ) {
            $description = trim( (string) get_bloginfo( 'description' ) );
        }

        if ( '' === trim( $description ) ) {
            $description = $default_description;
        }

        // Imagem destacada ou imagem padrão.
        $thumbnail_url = get_the_post_thumbnail_url( $post_id, 'large' );

        if ( $thumbnail_url ) {
            $image = $thumbnail_url;
        }

        $permalink = get_permalink( $post_id );

        if ( $permalink ) {
            $url = $permalink;
        }

        // Páginas utilizam website; posts e CPTs utilizam article.
        $type = 'page' === get_post_type( $post_id ) ? 'website' : 'article';

        $output_open_graph = true;
    }

    // Limpeza final dos textos.
    $title       = trim( wp_strip_all_tags( (string) $title ) );
    $description = trim( wp_strip_all_tags( (string) $description ) );
    $image       = esc_url( $image );

    // Open Graph: página inicial e páginas individuais.
    if ( $output_open_graph ) {
        echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";

        if ( '' !== $description ) {
            echo '<meta property="og:description" content="' . esc_attr( $description ) . '" />' . "\n";
        }

        if ( '' !== $image ) {
            echo '<meta property="og:image" content="' . $image . '" />' . "\n";
        }

        echo '<meta property="og:url" content="' . esc_url( $url ) . '" />' . "\n";
        echo '<meta property="og:type" content="' . esc_attr( $type ) . '" />' . "\n";
    }

    // Twitter Cards: mantém as tags disponíveis em todas as páginas.
    echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";

    if ( '' !== $description ) {
        echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '" />' . "\n";
    }

    if ( '' !== $image ) {
        echo '<meta name="twitter:image" content="' . $image . '" />' . "\n";
    }
}

add_action( 'wp_head', 'add_custom_og_tags' );
