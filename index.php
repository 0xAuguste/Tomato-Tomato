<?php
define('__ROOT__', dirname(__FILE__));

require_once(__ROOT__.'/backend/auth/session.php');
$loggedIn = isLoggedIn(); // Starts the session before any output, so the header can show Log Out
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Tomato Tomato</title>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap">
	<link href="/assets/css/main.css?v=1" type="text/css" rel="stylesheet">
	<link href="/assets/css/recipe-index.css?v=2" type="text/css" rel="stylesheet">
</head>
<body>
	<header id="recipe-index-header">
		<?php
		require_once(__ROOT__.'/backend/utils/printers.php');
		printHeader();
		?>

		<!-- Filters the list as you type or pick tags (recipeIndex.js) -->
		<div id="recipe-filters">
			<div id="search-bar">
				<label for="recipe-search" id="search-icon" aria-hidden="true">
					<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><line x1="15.5" y1="15.5" x2="21" y2="21"/></svg>
				</label>
				<input type="search" id="recipe-search" aria-label="Search recipes" autocomplete="off">
				<button type="button" id="filter-toggle" aria-expanded="false" aria-controls="filter-panel">Add filters</button>
			</div>
			<div id="filter-panel" hidden>
				<div id="tag-filters"></div> <!-- One dropdown per category (tagFilter.js) -->
			</div>
			<div id="filter-pills"></div> <!-- Picked tags from every dropdown, shown even while the filters are hidden -->
			<svg id="recipe-divider" viewBox="8 22 244 22" aria-hidden="true" focusable="false">
				<defs>
					<path id="divider-leaf" d="M0 0C-3-2-6-6-5-9C-5-12-2-14 0-17C3-14 6-11 6-8C7-5 4-1 0 0Z"/>
					<g id="divider-sprig">
						<path d="M12 34C51.3 20 90.7 44 130 34" fill="none" stroke="currentColor" stroke-width="1.05" stroke-linecap="round"/>
						<g fill="currentColor">
							<use href="#divider-leaf" transform="translate(18 32.1) rotate(-78) scale(.36)"/>
							<use href="#divider-leaf" transform="translate(33 29.7) rotate(-39) scale(.45)"/>
							<use href="#divider-leaf" transform="translate(48 29.8) rotate(-137) scale(.39)"/>
							<use href="#divider-leaf" transform="translate(63 31.3) rotate(-29) scale(.52)"/>
							<use href="#divider-leaf" transform="translate(78 33.6) rotate(-148) scale(.47)"/>
							<use href="#divider-leaf" transform="translate(93 35.6) rotate(-20) scale(.47)"/>
							<use href="#divider-leaf" transform="translate(107 36.5) rotate(-148) scale(.4)"/>
							<use href="#divider-leaf" transform="translate(118 36.1) rotate(-25) scale(.33)"/>
						</g>
					</g>
				</defs>
				<g transform="translate(0 66) scale(1 -1)">
					<use href="#divider-sprig"/>
					<use href="#divider-sprig" transform="translate(260 0) scale(-1 1)"/>
				</g>
			</svg>
		</div>
	</header>

	<main id="recipe-body">
		<!-- Logged-in users get an edit link next to each recipe (recipeIndex.js) -->
		<ul id="recipe-list"<?php if ($loggedIn) echo ' data-logged-in'; ?>></ul>
	</main>

	<script src="/assets/js/db-handler.js?v=1"></script>
	<script src="/assets/js/tagFilter.js?v=1"></script>
	<script src="/assets/js/recipeIndex.js?v=3"></script>
</body>
</html>
