<?php
define('__ROOT__', dirname(dirname(__FILE__)));

require_once(__ROOT__.'/backend/auth/session.php');
requireLoginPage(); // Before any output, so the redirect header can be sent
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Recipe Creator</title>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..800;1,400..800&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap">
	<link href="/assets/css/main.css?v=1" type="text/css" rel="stylesheet">
	<link href="/assets/css/recipe-creator.css?v=2" type="text/css" rel="stylesheet">
</head>
<body>
	<?php
	require_once(__ROOT__.'/backend/utils/printers.php');
	printHeader();
	?>
	
	<div id="recipe-body">
		<input name="recipe-title" id="recipe-title" placeholder="Recipe Name" autocomplete="off">

		<h4 class="section-label">Description</h4>
		<!-- Description, Process and Notes editors are created by recipeEditor.js -->
		<div name="recipe-description" id="recipe-description" class="user-input text-entry"></div>

		<h4 class="section-label">Process</h4>
		<div name="recipe-process" id="recipe-process" class="user-input text-entry"></div>
		<p class="editor-shortcuts"><b>Shift + Return</b> to add an ingredient &nbsp;·&nbsp; <b>#</b> to toggle a section header</p>

		<h4 class="section-label">Notes</h4>
		<div name="recipe-notes" id="recipe-notes" class="user-input text-entry"></div>
		<p class="editor-shortcuts"><b>Tab</b> to indent a list item &nbsp;·&nbsp; <b>Shift + Tab</b> to outdent</p>

		<h4 class="section-label">Other Optional Info</h4>
		<div id="recipe-metadata-bottom">
            <div class="metadata-field user-input">
                <div class="section-label">Yield</div>
                <input type="text" id="recipe-yield-input" class="user-input">
            </div>
            <div class="metadata-field user-input">
                <div class="section-label">Author</div>
                <!-- Authors are stored in the source table. Picked authors are kept in selectedOptions.source (createRecipe.js) and shown below -->
                <div class="dropdown-container">
                    <input type="text" id="recipe-source-input" class="dropdown-input" autocomplete="off" data-multiselect="source" onkeyup="optionFilter(this, 'source')" onblur="hideDropdown(this)">
                    <div class="dropdown-list-container"><ul class="dropdown-list"></ul></div>
                </div>
                <div class="selected-options"></div>
            </div>
            <div class="metadata-field user-input">
                <div class="section-label">Source Link</div>
                <input type="url" id="recipe-source-link-input" class="user-input" autocomplete="off">
            </div>
			<div class="metadata-field user-input">
                <label class="section-label" for="recipe-cuisine-input">Cuisine</label>
                <div class="dropdown-container">
                    <input type="text" id="recipe-cuisine-input" class="dropdown-input" autocomplete="off" data-multiselect="cuisine"
                        onkeyup="optionFilter(this, 'cuisine')"
                        onfocus="showDropdown(this, 'cuisine', true)"
                        onclick="optionFilter(this, 'cuisine')"
                        onblur="hideDropdown(this)">
                    <div class="dropdown-list-container"><ul class="dropdown-list"></ul></div>
                </div>
                <div class="selected-options"></div>
            </div>
            <div class="metadata-field user-input">
                <label class="section-label" for="recipe-season-input">Season</label>
                <div class="dropdown-container">
                    <input type="text" id="recipe-season-input" class="dropdown-input" data-multiselect="season" readonly
                        onfocus="showDropdown(this, 'season', true)"
                        onclick="showDropdown(this, 'season', true)"
                        onblur="hideDropdown(this)">
                    <div class="dropdown-list-container"><ul class="dropdown-list"></ul></div>
                </div>
                <div class="selected-options"></div>
            </div>
            <div class="metadata-field user-input">
                <label class="section-label" for="recipe-type-input">Type</label>
                <div class="dropdown-container">
                    <input type="text" id="recipe-type-input" class="dropdown-input" data-multiselect="type" readonly
                        onfocus="showDropdown(this, 'type', true)"
                        onclick="showDropdown(this, 'type', true)"
                        onblur="hideDropdown(this)">
                    <div class="dropdown-list-container"><ul class="dropdown-list"></ul></div>
                </div>
                <div class="selected-options"></div>
            </div>
            <div class="metadata-field user-input">
                <label class="section-label" for="recipe-meal-input">Meal</label>
                <div class="dropdown-container">
                    <input type="text" id="recipe-meal-input" class="dropdown-input" data-multiselect="meal" readonly
                        onfocus="showDropdown(this, 'meal', true)"
                        onclick="showDropdown(this, 'meal', true)"
                        onblur="hideDropdown(this)">
                    <div class="dropdown-list-container"><ul class="dropdown-list"></ul></div>
                </div>
                <div class="selected-options"></div>
            </div>
            <div class="metadata-field user-input checkbox-field">
                <!-- Checked recipes show up in the ingredient dropdown -->
                <label class="section-label" for="recipe-list-as-ingredient">List as ingredient?</label>
                <input type="checkbox" id="recipe-list-as-ingredient">
            </div>
        </div>
	</div>
	<button type="button" id="save-recipe-button" onclick="saveRecipe()">Save Recipe</button>
	<!-- Shown once the creator is editing a saved recipe (setEditMode in createRecipe.js) -->
	<button type="button" id="delete-recipe-button" onclick="deleteRecipe()" style="display: none">Delete Recipe</button>

	<div id="add-ingredient-panel" style="display: none">
		<div class="ingredient-panel-content">
			<span class="close-button" onclick="closeAddIngredient()">&times;</span>

			<div class="ingredient-panel">
				<div class="add-ingred-field">
					<label for="add-ingred-quantity">Quantity</label>
					<input type="text" name="add-ingred-quantity" id="add-ingred-quantity" autocomplete="off">
				</div>
				
				<div class="add-ingred-field dropdown-container">
					<label for="add-ingred-unit-input">Unit</label>
					<input type="text" id="add-ingred-unit-input" class="dropdown-input" autocomplete="off"
						onkeyup="optionFilter(this, 'unit')"
						onfocus="showDropdown(this, 'unit', true)"
						onblur="hideDropdown(this)">
					<input type="hidden" id="add-ingred-unit-id">
					<div class="dropdown-list-container">
						<ul id="add-ingred-unit-list" class="dropdown-list"></ul>
					</div>
				</div>

				<div class="add-ingred-field dropdown-container">
					<label for="add-ingred-name-input">Ingredient</label>
					<input type="text" id="add-ingred-name-input" class="dropdown-input" autocomplete="off"
						onkeyup="optionFilter(this, 'ingredient')"
						onfocus="showDropdown(this, 'ingredient', false)"
						onblur="hideDropdown(this)">
					<input type="hidden" id="add-ingred-name-id">
					<div class="dropdown-list-container">
						<ul id="add-ingred-name-list" class="dropdown-list"></ul>
					</div>
				</div>

				<div class="add-ingred-field">
					<label for="add-ingred-display">Display Text</label>
					<input type="text" name="add-ingred-display" id="add-ingred-display" autocomplete="off">
				</div>
			</div>
			<button type="submit" id="save-ingredient-button" onclick="saveAddIngredient()">Add Ingredient to Recipe</button>

			<div id="create-ingredient-panel" class="ingredient-panel">
				<div class="add-ingred-field dropdown-container">
					<label for="create-ingred-name-input">Name</label>
					<input type="text" id="create-ingred-name-input" class="dropdown-input" autocomplete="off"
						onkeyup="optionFilter(this, 'ingredient')"
						onfocus="showDropdown(this, 'ingredient', false)"
						onblur="hideDropdown(this)">
					<input type="hidden" id="create-ingred-name-id">
					<div class="dropdown-list-container">
						<ul id="create-ingred-name-list" class="dropdown-list"></ul>
					</div>
				</div>
				<div class="add-ingred-field dropdown-container">
					<label for="create-ingred-class-input">Class</label>
					<input type="text" id="create-ingred-class-input" class="dropdown-input" autocomplete="off"
						onkeyup="optionFilter(this, 'ingredientCategory')"
						onfocus="showDropdown(this, 'ingredientCategory', true)"
						onblur="hideDropdown(this)">
					<input type="hidden" id="create-ingred-class-id">
					<div class="dropdown-list-container">
						<ul id="create-ingred-class-list" class="dropdown-list"></ul>
					</div>
				</div>
				<button type="submit" id="save-new-ingredient-button" onclick="saveNewIngredientToDB()">Save Ingredient To Database</button>
			</div>
		</div>
	</div>

	<script src="/assets/js/db-handler.js?v=1"></script>
	<script src="/assets/js/recipeData.js?v=4"></script>
	<script src="/assets/js/createRecipe.js?v=3"></script>
	<script type="module" src="/assets/js/recipeEditor.js?v=4"></script>
</body>
</html>