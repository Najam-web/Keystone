        </div>
        <?php
        /**
         * Init
         */
        $ozark_footer_class = ['gs-site-footer'];
        $ozark_footer_template_class = ['gs-footer-template'];

        /**
         * Type
         */
        $ozark_footer_type = ozark_inherit_option('footer_type', 'footer_type', '1');
        $ozark_footer_template = '';
        if (get_field('footer_type', get_queried_object()) == '1') {
	        $ozark_footer_template = get_theme_mod('footer_template');
        } elseif (get_field('footer_type', get_queried_object()) == '3' && get_field('footer_template')) {
	        $ozark_footer_template = get_field('footer_template');
        } else {
	        $ozark_footer_template = get_theme_mod('footer_template');
        }

        /**
         * Parallax
         */
        if (ozark_inherit_option('footer_parallax', 'footer_parallax', '2') == '1') {
            $ozark_footer_class[] = 'site-footer-sticky';
            $ozark_footer_template_class[] = 'site-footer-sticky';
        }
        ?>
        <?php if (apply_filters('ozark_display_footer', true) && $ozark_footer_type != '2' ) : ?>
            <?php
            // Skin
            if (ozark_inherit_option('footer_skin', 'footer_skin', '1') == '1') {
                $ozark_footer_class[] = 'site-footer-dark';
            } else {
                $ozark_footer_class[] = 'site-footer-light';
            }

            // Container
            if (ozark_inherit_option('footer_container', 'footer_container', '1') == '2' && !is_search()) {
                $ozark_footer_class[] = 'gs-site-footer--wide-container';
            }
            ?>
            <footer class="<?php echo esc_attr(implode(' ', $ozark_footer_class)) ?>">
                <?php get_template_part('tpls/footer/widgets') ?>
			
                <?php get_template_part('tpls/footer/copyright') ?>
					<div class="footer_link"> 
                  <div class="container "> 
						   <p>
					<a href="https://keystone.work/refund-policy/">Refund Policy</a> | <a href="https://keystone.work/legal-disclaimer/">Legal Disclaimer</a> | <a href="https://keystone.work/privacy-policy/">Privacy Policy</a>
				</p>
					   
				</div>
					</div>
            </footer>
        <?php endif;

        // Elementor
        if ($ozark_footer_type == '2') :
            ?>
            <footer class="<?php echo esc_attr(implode(' ', $ozark_footer_template_class)) ?>">
                <?php echo ozark_get_custom_template($ozark_footer_template) ?>
            </footer>
        <?php endif; ?>

        <?php get_template_part('tpls/extra/to-top') ?>

	</div>  <!-- /.site-content -->

	<?php wp_footer(); ?>
<style>
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s;
  }

  .modal-overlay.active {
    opacity: 1;
    visibility: visible;
  }

  .modal {
    background: #fff;
    width: 50%;
    max-height: 70%;
    overflow-y: auto;
    border-radius: 4px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
  }

  .modal-header {
    background-color: #c81f2c;
    color: white;
    padding: 12px 20px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 18px;
    text-align: center;
  }

  .modal-content {
    padding: 20px;
    color: #333;
    line-height: 1.6;
    font-size: 15px;
  }

  .modal-footer {
    text-align: center;
    padding: 20px;
    padding-top: 0;
    padding-bottom: 40px;
  }

  .agree-btn {
    background: #000;
    color: #fff;
    border: none;
    padding: 16px 32px;
    font-size: 15px;
    cursor: pointer;
    transition: background 0.3s ease;
    width: 65%;
    margin-left: auto;
    margin-right: auto;
  }

  .agree-btn:hover {
    background: #333;
  }

  @media (max-width: 768px) {
    .modal {
      width: 90%;
    }
  }
</style>

<div id="disclaimerModal" class="modal-overlay">
  <div class="modal">
    <div class="modal-header">LEGAL DISCLAIMER</div>
    <div class="modal-content">
      <p>
        This disclaimer (“Disclaimer”) will be applicable to the Website. By using or accessing the Website you agree
        with the Disclaimer without any qualification or limitation. The Company reserves the right to add, alter or
        delete material from the Website at any time and may, at any time, revise these Terms without notifying you.
        You are bound by any such amendments and the Company, therefore, advises that you periodically visit this page
        to review the current Terms.
      </p>
      <p>
        The Websites and all their content are being provided on an “as is” and “as available” basis. No information
        given under this Website creates a warranty or expands the scope of any warranty that cannot be disclaimed
        under applicable law. Your use of the Website is solely at your own risk. This website is for guidance only.
        It does not constitute part of an offer or contract. Design & specifications are subject to change without
        prior notice. Computer-generated images are the artist’s impression and are indicative of the actual designs.
      </p>
      <p>
        The particulars contained on the Website regarding the details of the Projects/developments undertaken by the
        Company including depicting banners/posters of the Project contents are being periodically modified in terms
        of the stipulations/recommendations under the Real Estate Regulation Act, 2016 and Rules made thereunder
        (“RERA”) and accordingly may not be fully in line thereof as of date. You are therefore required to verify all
        the details, including area, amenities, services, terms of sales and payments, and other relevant terms
        independently with the company prior to concluding any decision for buying any unit(s) in any of the said
        projects.
      </p>
      <p>
        Though all efforts have to be made to ensure accuracy, however, in no event will the Company be held liable
        for claims made by the users including seeking any cancellation for any of the inaccuracies in the information
        provided in this Website. The Company will under no circumstance be liable for any expense, loss or damage
        including, without limitation, indirect or consequential loss or damage, or any expense, loss or damage
        whatsoever arising from use, or loss of use, of data, arising out of or in connection with the use of this
        website.
      </p>
      <p>
        “The Particulars of the Projects mentioned herein are for reference only and there is no intention of Keystone
        to use any these designs or to pass off whatsoever as it only showcases the experience of Keystone’s
        management, employees or professionals in the Projects undertaken by them in their previous place of work and
        Keystone will not bear any liability whatsoever with respect to same”.
      </p>
    </div>
    <div class="modal-footer">
      <button id="agreeBtn" class="agree-btn">I Agree</button>
    </div>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("disclaimerModal");

    // ✅ Show only on homepage in WordPress
    if (typeof is_front_page !== "undefined" && !is_front_page) return;

    // Fallback for non-PHP JS environments:
    const currentURL = window.location.pathname;
    const isHomePage =
      currentURL === "/" ||
      currentURL === "/home/" ||
      currentURL === "/index.php" ||
      currentURL === "/index.html";
    if (!isHomePage && typeof is_front_page === "undefined") return;

    // ✅ Show once per day
    const today = new Date().toISOString().split("T")[0];
    const lastShownDate = localStorage.getItem("disclaimerLastShownDate");

    if (lastShownDate !== today) {
      modal.classList.add("active");
      document.body.style.overflow = "hidden";
    }

    document.getElementById("agreeBtn").addEventListener("click", () => {
      localStorage.setItem("disclaimerLastShownDate", today);
      modal.classList.remove("active");
      document.body.style.overflow = "auto";
    });
  });
</script>

</body>
</html>

<script>
jQuery(document).ready(function($) {
  $(".elementor-element-660c463").find("figcaption").html("Elevate Wardha ");
  $(".elementor-element-660c463").click(function() {
    window.open('https://keystone.work/ongoing-projects/elevate-wardha/', '_self');
  });
});
</script>