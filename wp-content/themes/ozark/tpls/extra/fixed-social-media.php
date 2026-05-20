<?php

// Social Media
$ozark_social_media_visibility = ozark_inherit_option('fixed_social_media_visibility', 'fixed_social_media_visibility', '1');
$ozark_social_media_enabled = get_theme_mod('fixed_social_media_enabled', ['facebook', 'twitter', 'vimeo', 'linkedin']);

?>
<div class="gs-social-media-fixed">
	<?php ozark_social_media($ozark_social_media_visibility, $ozark_social_media_enabled) ?>
</div>
