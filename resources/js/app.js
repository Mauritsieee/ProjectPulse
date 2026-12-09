import { marked } from 'marked';

const descriptionClassName = 'prose prose-sm prose-invert max-w-none mb-8 prose-headings:text-cyan-400 prose-headings:font-bold prose-a:text-cyan-400 prose-a:hover:text-cyan-300 prose-a:underline prose-strong:text-slate-100 prose-code:text-orange-300 prose-code:bg-slate-900 prose-code:px-2 prose-code:py-1 prose-code:rounded prose-pre:bg-slate-900 prose-pre:border prose-pre:border-slate-700 prose-blockquote:border-l-cyan-400 prose-blockquote:text-slate-300 cursor-pointer hover:opacity-80 transition';

// Render markdown elements on page load
document.addEventListener('DOMContentLoaded', () => {
    const markdownElements = document.querySelectorAll('[data-original-markdown]');
    markdownElements.forEach(element => {
        const markdown = JSON.parse(element.dataset.originalMarkdown);
        element.innerHTML = marked.parse(markdown, { breaks: true });
        element.classList.add('markdown-rendered');
    });

    // Setup inline description editor
    const descriptionDisplay = document.getElementById('task-description-display');
    if (descriptionDisplay) {
        descriptionDisplay.addEventListener('click', enableDescriptionEdit);
    }

    // Setup markdown preview in edit form
    const markdownEditors = document.querySelectorAll('textarea[data-markdown-editor]');
    markdownEditors.forEach(textarea => {
        textarea.addEventListener('keydown', handleKeyboardShortcuts);
    })
});

function createDescriptionDisplay(taskId, markdown) {
    const displayDiv = document.createElement('div');
    displayDiv.id = 'task-description-display';
    displayDiv.dataset.taskId = taskId;
    displayDiv.dataset.originalMarkdown = JSON.stringify(markdown);
    displayDiv.className = descriptionClassName;
    displayDiv.innerHTML = marked.parse(markdown, { breaks: true });
    displayDiv.addEventListener('click', enableDescriptionEdit);
    return displayDiv;
}

function enableDescriptionEdit(e) {
    // Don't edit if already editing or if clicking a link
    if (e.target.tagName === 'A' || document.getElementById('description-editor-inline')) {
        return;
    }

    const displayDiv = document.getElementById('task-description-display');
    const originalMarkdown = JSON.parse(displayDiv.dataset.originalMarkdown);
    const taskId = displayDiv.dataset.taskId;

    // Create textarea
    const textarea = document.createElement('textarea');
    textarea.id = 'description-editor-inline';
    textarea.value = originalMarkdown;
    textarea.className = 'w-full h-96 p-4 bg-slate-900 border border-cyan-500 rounded-lg text-slate-200 font-mono text-sm resize-none focus:outline-none focus:ring-2 focus:ring-cyan-500 mb-2';
    textarea.style.fontFamily = 'monospace';

    // Create button wrapper - only Cancel button
    const cancelBtn = document.createElement('button');
    cancelBtn.textContent = 'Cancel';
    cancelBtn.className = 'px-4 py-2 bg-slate-700 text-slate-200 rounded-lg hover:bg-slate-600 transition font-medium';
    cancelBtn.onclick = () => cancelEdit(originalMarkdown);

    const buttonWrapper = document.createElement('div');
    buttonWrapper.className = 'flex gap-2 mb-8';
    buttonWrapper.appendChild(cancelBtn);

    // Replace display with editor
    displayDiv.replaceWith(textarea);
    textarea.after(buttonWrapper);

    // Setup keyboard shortcuts
    textarea.addEventListener('keydown', handleKeyboardShortcuts);

    // Auto-save on blur (lose focus)
    textarea.addEventListener('blur', () => {
        const textarea = document.getElementById('description-editor-inline');
        if (textarea) {
            saveDescription(taskId, textarea.value);
        }
    });

    // Auto-focus
    textarea.focus();
}

function handleKeyboardShortcuts(e) {
    const textarea = document.getElementById('description-editor-inline');
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    const selectedText = text.substring(start, end);

    if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
        e.preventDefault();
        textarea.value = text.substring(0, start) + '**' + selectedText + '**' + text.substring(end);
        textarea.selectionStart = textarea.selectionEnd = start + 2;
    } else if ((e.ctrlKey || e.metaKey) && e.key === 'i') {
        e.preventDefault();
        textarea.value = text.substring(0, start) + '*' + selectedText + '*' + text.substring(end);
        textarea.selectionStart = textarea.selectionEnd = start + 1;
    } else if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
        e.preventDefault();
        textarea.value = text.substring(0, start) + '[' + (selectedText || 'text') + '](url)' + text.substring(end);
        textarea.selectionStart = textarea.selectionEnd = start + selectedText.length + 8;
    }
}

function saveDescription(taskId, markdown) {
    const textarea = document.getElementById('description-editor-inline');
    if (!textarea) return;

    // Send to server
    fetch(`/tasks/${taskId}/description`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ description: markdown })
    })
    .then(response => {
        if (!response.ok) throw new Error('Save failed');
        return response.json();
    })
    .then(data => {
        const textarea = document.getElementById('description-editor-inline');
        if (!textarea) return;

        const buttonWrapper = textarea.nextElementSibling;
        const displayDiv = createDescriptionDisplay(taskId, markdown);

        textarea.replaceWith(displayDiv);
        buttonWrapper.remove();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to save description');
    });
}

function cancelEdit(originalMarkdown) {
    const textarea = document.getElementById('description-editor-inline');
    if (!textarea) return;

    const taskId = textarea.dataset.taskId || document.querySelector('[data-task-id]')?.dataset.taskId;
    const buttonWrapper = textarea.nextElementSibling;
    const displayDiv = createDescriptionDisplay(taskId, originalMarkdown);

    textarea.replaceWith(displayDiv);
    buttonWrapper.remove();
}
