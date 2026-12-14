<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 * @package solo
 * @since   1.0.2
 */
?>

<footer class="page-footer">

    <div class="footer-base">
        <div class="site-copyright">
            <small><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="bookmark">
            <?php 
            printf( '<small>%s &copy; %s</small>',
                bloginfo( 'name' ),
                esc_html( gmdate( 'Y' ) ) 
            ); ?></a><span class="myhero-poweredby"> | Powered by <em>ClassicPress</em> </span></small>
        </div>
        <div class="upto">
            <a class="back_to_top" title="<?php esc_attr_e('Top of page link', 'myhero'); ?>">
                <sup title="<?php esc_attr_e('Top of page link', 'myhero'); ?>">^</sup></a>
        </div>
    </div>
    
</footer>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.querySelector('.menu-toggle');
  var menuContainer = document.getElementById('primary-menu-container');
  if (!toggle || !menuContainer) return;

  toggle.addEventListener('click', function () {
    var expanded = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!expanded));
    menuContainer.classList.toggle('is-open');
  });

  // Allow parent items with submenus to toggle cleanly on mobile taps
  var parentLinks = menuContainer.querySelectorAll('.menu-item-has-children > a, .page_item_has_children > a');
  parentLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (window.innerWidth < 801) {
        var parentLi = link.parentElement;
        if (!parentLi.classList.contains('submenu-open')) {
          e.preventDefault();
          parentLi.classList.add('submenu-open');
        }
      }
    });
  });
});
</script>
<?php wp_footer(); ?>
</body>
</html>