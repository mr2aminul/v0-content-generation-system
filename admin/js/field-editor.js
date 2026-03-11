/**
 * Visual Field Editor JavaScript
 * 
 * Handles drag-drop, field selection, property editing, and real-time preview.
 */

class FieldEditor {
    constructor(containerSelector, canvasSelector) {
        this.container = document.querySelector(containerSelector);
        this.canvas = document.querySelector(canvasSelector);
        this.selectedField = null;
        this.fields = [];
        this.scale = 1;
        
        this.init();
    }

    /**
     * Initialize editor
     */
    init() {
        this.loadFields();
        this.setupEventListeners();
        this.calculateScale();
    }

    /**
     * Load fields from page
     */
    loadFields() {
        const fieldElements = document.querySelectorAll('.field-overlay');
        fieldElements.forEach(el => {
            const fieldId = el.getAttribute('data-field-id');
            this.fields.push({
                id: fieldId,
                element: el
            });
        });
    }

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Click to select field
        this.canvas.addEventListener('click', (e) => {
            if (e.target.classList.contains('field-overlay')) {
                this.selectField(e.target.getAttribute('data-field-id'));
            }
        });

        // Drag to move fields
        let dragging = null;
        let startX, startY, startLeft, startTop;

        this.canvas.addEventListener('mousedown', (e) => {
            if (e.target.classList.contains('field-overlay')) {
                dragging = e.target;
                startX = e.clientX;
                startY = e.clientY;
                startLeft = parseInt(dragging.style.left) || 0;
                startTop = parseInt(dragging.style.top) || 0;
            }
        });

        document.addEventListener('mousemove', (e) => {
            if (dragging) {
                const deltaX = e.clientX - startX;
                const deltaY = e.clientY - startY;

                dragging.style.left = (startLeft + deltaX) + 'px';
                dragging.style.top = (startTop + deltaY) + 'px';
            }
        });

        document.addEventListener('mouseup', (e) => {
            if (dragging) {
                // Save position
                this.saveFieldPosition(dragging.getAttribute('data-field-id'));
                dragging = null;
            }
        });

        // Resize fields
        this.setupResize();
    }

    /**
     * Setup field resizing
     */
    setupResize() {
        // Add resize handles to selected field
        // Implementation here
    }

    /**
     * Select field
     */
    selectField(fieldId) {
        // Remove previous selection
        if (this.selectedField) {
            const el = document.querySelector(`[data-field-id="${this.selectedField}"]`);
            if (el) el.classList.remove('selected');
        }

        this.selectedField = fieldId;

        // Mark selected
        const el = document.querySelector(`[data-field-id="${fieldId}"]`);
        if (el) el.classList.add('selected');

        // Load properties
        this.loadFieldProperties(fieldId);
    }

    /**
     * Load field properties panel
     */
    loadFieldProperties(fieldId) {
        const panel = document.getElementById('propertiesPanel');
        
        // Make API call to get field details
        fetch(`/api/fields?id=${fieldId}`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    panel.innerHTML = this.renderPropertyPanel(data.data);
                    this.attachPropertyListeners();
                }
            })
            .catch(err => console.error(err));
    }

    /**
     * Render property panel HTML
     */
    renderPropertyPanel(field) {
        return `
            <div class="properties-header">
                ${field.field_name}
                <span style="float: right; cursor: pointer;" onclick="fieldEditor.deleteField('${field.id}')">✕</span>
            </div>

            <div class="property-group">
                <label class="property-label">Field Name</label>
                <input type="text" id="prop-name" value="${field.field_name}" class="property-input" onchange="fieldEditor.updateField('${field.id}', {field_name: this.value})">
            </div>

            <div class="property-group">
                <label class="property-label">Field Type</label>
                <select id="prop-type" class="property-select" onchange="fieldEditor.updateField('${field.id}', {field_type: this.value})">
                    <option value="text" ${field.field_type === 'text' ? 'selected' : ''}>Text</option>
                    <option value="email" ${field.field_type === 'email' ? 'selected' : ''}>Email</option>
                    <option value="number" ${field.field_type === 'number' ? 'selected' : ''}>Number</option>
                    <option value="date" ${field.field_type === 'date' ? 'selected' : ''}>Date</option>
                    <option value="textarea" ${field.field_type === 'textarea' ? 'selected' : ''}>Textarea</option>
                </select>
            </div>

            <div class="property-group">
                <label class="property-label">Required</label>
                <input type="checkbox" ${field.is_required ? 'checked' : ''} onchange="fieldEditor.updateField('${field.id}', {is_required: this.checked})">
            </div>

            <div class="property-group">
                <label class="property-label">Font Size</label>
                <input type="number" value="${field.font_size}" min="8" max="72" class="property-input" onchange="fieldEditor.updateField('${field.id}', {font_size: this.value})">
            </div>

            <div class="property-group">
                <label class="property-label">Text Color</label>
                <div class="color-picker">
                    <input type="color" value="${field.color}" class="color-input" onchange="fieldEditor.updateField('${field.id}', {color: this.value})">
                    <input type="text" value="${field.color}" class="color-text" readonly>
                </div>
            </div>

            <div class="property-group">
                <label class="property-label">Background Color</label>
                <div class="color-picker">
                    <input type="color" value="${field.background_color !== 'transparent' ? field.background_color : '#ffffff'}" class="color-input" onchange="fieldEditor.updateField('${field.id}', {background_color: this.value})">
                    <label><input type="checkbox" onchange="fieldEditor.updateField('${field.id}', {background_color: this.checked ? 'transparent' : '#ffffff'})"> Transparent</label>
                </div>
            </div>

            <div class="property-group">
                <label class="property-label">Opacity</label>
                <input type="range" min="0" max="1" step="0.1" value="${field.opacity}" onchange="fieldEditor.updateField('${field.id}', {opacity: this.value})">
            </div>

            <div class="property-group">
                <label class="property-label">Rotation (degrees)</label>
                <input type="number" value="${field.rotation}" min="0" max="360" class="property-input" onchange="fieldEditor.updateField('${field.id}', {rotation: this.value})">
            </div>

            <div style="text-align: center; margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                <button onclick="fieldEditor.deleteField('${field.id}')" class="btn" style="background: #f56565; color: white;">Delete Field</button>
            </div>
        `;
    }

    /**
     * Update field property
     */
    updateField(fieldId, data) {
        const formData = new FormData();
        Object.entries(data).forEach(([key, value]) => {
            formData.append(key, value);
        });

        fetch(`/api/fields?id=${fieldId}`, {
            method: 'PUT',
            body: JSON.stringify(data),
            headers: {'Content-Type': 'application/json'}
        })
        .then(r => r.json())
        .then(result => {
            if (result.success) {
                console.log('Field updated');
            } else {
                alert(result.error);
            }
        })
        .catch(err => console.error(err));
    }

    /**
     * Save field position
     */
    saveFieldPosition(fieldId) {
        const el = document.querySelector(`[data-field-id="${fieldId}"]`);
        const left = parseInt(el.style.left) || 0;
        const top = parseInt(el.style.top) || 0;
        const width = el.offsetWidth;
        const height = el.offsetHeight;

        this.updateField(fieldId, {
            position_x: left,
            position_y: top,
            width: width,
            height: height
        });
    }

    /**
     * Delete field
     */
    deleteField(fieldId) {
        if (confirm('Delete this field?')) {
            fetch(`/api/fields?id=${fieldId}`, {
                method: 'DELETE'
            })
            .then(r => r.json())
            .then(result => {
                if (result.success) {
                    document.querySelector(`[data-field-id="${fieldId}"]`).remove();
                    this.selectedField = null;
                    document.getElementById('propertiesPanel').innerHTML = '<p>Select a field to edit</p>';
                } else {
                    alert(result.error);
                }
            });
        }
    }

    /**
     * Add new field
     */
    addField() {
        // Show dialog to create field
        console.log('Add field');
    }

    /**
     * Calculate canvas scale
     */
    calculateScale() {
        // Calculate scale factor for responsive positioning
    }

    /**
     * Attach property listeners
     */
    attachPropertyListeners() {
        // Attach any dynamic listeners
    }
}

// Initialize editor on page load
document.addEventListener('DOMContentLoaded', () => {
    window.fieldEditor = new FieldEditor('.editor-container', '#templateCanvas');
});
