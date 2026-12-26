class RecipeData {
    constructor() {
        this.name = "";
        this.description = [];
        this.process = [];
        this.notes = []; // Paragraphs and lists, including nested lists
        this.ingredients = [];
        this.yield = "";
        this.sources = []; // Author (source table) IDs
        this.sourceLink = "";
        this.cuisines = [];
        this.meals = [];
        this.seasons = [];
        this.types = [];
        this.listAsIngredient = false; // Show this recipe in the ingredient dropdown
    }

    // Reads paragraphs from the description editor (see recipeEditor.js) as an array of strings
    parseDescription(editor) {
        const structuredDescription = [];

        editor.state.doc.forEach(block => {
            structuredDescription.push(block.textContent);
        });
        this.description = structuredDescription;
    }

    // Reads headers, paragraphs and lists (text + inline ingredients) from the process editor
    parseProcess(editor) {
        this.process = this.parseBlocks(editor);
    }

    // Reads paragraphs and lists from the notes editor
    parseNotes(editor) {
        this.notes = this.parseBlocks(editor);
    }

    // Reads an editor's headers, paragraphs and lists as an array of blocks
    parseBlocks(editor) {
        const blocks = [];

        editor.state.doc.forEach(block => {
            if (block.type.name === 'heading') {
                blocks.push({ type: 'header', text: block.textContent });
            } else if (block.type.name === 'paragraph') {
                const paragraphContent = this.parseParagraph(block);
                if (paragraphContent.length > 0) {
                    blocks.push({ type: 'paragraph', content: paragraphContent });
                }
            } else if (block.type.name === 'bulletList' || block.type.name === 'orderedList') {
                const list = this.parseList(block);
                if (list) blocks.push(list);
            }
        });
        return blocks;
    }

    parseList(listNode) {
        const items = [];
        listNode.forEach(item => {
            const blocks = [];
            item.forEach(child => {
                if (child.type.name === 'paragraph') {
                    blocks.push({ type: 'paragraph', content: this.parseParagraph(child) });
                } else if (child.type.name === 'bulletList' || child.type.name === 'orderedList') {
                    const list = this.parseList(child);
                    if (list) blocks.push(list);
                }
            });
            if (blocks.some(block => block.type === 'list' || block.content.length > 0)) {
                // Keep the existing segment-array format for single-paragraph items.
                items.push(blocks.length === 1 ? blocks[0].content : { blocks });
            }
        });
        if (items.length === 0) return null;

        const ordered = listNode.type.name === 'orderedList';
        return { type: 'list', ordered, items, ...(ordered ? { start: listNode.attrs.start } : {}) };
    }

    // Reads a paragraph node as an array of text and ingredient segments
    parseParagraph(paragraph) {
        const paragraphContent = [];
        paragraph.forEach((node, offset, index) => {
            if (node.isText) {
                // Skip whitespace-only text, except between two ingredients so they don't run together
                const betweenIngredients = index > 0 && index < paragraph.childCount - 1;
                if (node.text.trim() || betweenIngredients) {
                    paragraphContent.push({ type: 'text', text: node.text });
                }
            } else if (node.type.name === 'ingredient') {
                paragraphContent.push({
                    type: 'ingredient',
                    id: node.attrs.id, // Frontend ID
                    displayText: node.attrs.displayText
                });
            }
        });
        return paragraphContent;
    }

    // Collects the ingredients present in the process editor, so deleted ingredients are never saved
    parseIngredients(editor) {
        const ingredientsByID = new Map(); // Keyed by frontend ID, so a copy-pasted ingredient is saved once

        editor.state.doc.descendants(node => {
            if (node.type.name === 'ingredient' && !ingredientsByID.has(node.attrs.id)) {
                const a = node.attrs;
                ingredientsByID.set(a.id, new Ingredient(a.id, a.name, a.ingredientDbId, a.quantity, a.unit, a.unitDbId, a.displayText, a.linkedRecipeId));
            }
        });
        this.ingredients = [...ingredientsByID.values()];
    }
}

class Ingredient {
    constructor(id, name, ingredientDbId, quantity, unit, unitDbId, displayText, linkedRecipeId = "") {
        this.id = id; // Frontend unique ID (Date.now()), links process segments to recipe_ingredients rows
        this.name = name; // Display name
        this.quantity = quantity;
        this.unit = unit; // Display unit
        this.ingredientDbId = ingredientDbId; // Actual database ID for the ingredient
        this.unitDbId = unitDbId;           // Actual database ID for the unit
        this.displayText = displayText;
        this.linkedRecipeId = linkedRecipeId; // Recipe used as this ingredient (then ingredientDbId is empty)
    }
}