import 'bootstrap';

window.confirmDelete = (message) => window.confirm(message);

document.addEventListener('DOMContentLoaded', function () {
    const textareas = document.querySelectorAll('[data-markdown-editor]');

    textareas.forEach(function (textarea) {
        const toolbar = document.querySelector('[data-editor-toolbar="' + textarea.id + '"]');

        if (!toolbar) {
            return;
        }

        let history = [textarea.value];
        let historyPosition = 0;
        const undoButton = toolbar.querySelector('[data-editor-action="undo"]');
        const redoButton = toolbar.querySelector('[data-editor-action="redo"]');

        function updateButtons() {
            undoButton.disabled = historyPosition === 0;
            redoButton.disabled = historyPosition === history.length - 1;
        }

        function saveChange() {
            history = history.slice(0, historyPosition + 1);
            history.push(textarea.value);
            historyPosition = history.length - 1;
            updateButtons();
        }

        function addPrefix(text, prefix) {
            return text.split('\n').map(function (line) {
                return prefix + line;
            }).join('\n');
        }

        textarea.addEventListener('input', saveChange);

        toolbar.addEventListener('click', function (event) {
            const button = event.target.closest('button');

            if (!button) {
                return;
            }

            const action = button.dataset.editorAction;

            if (action === 'undo' && historyPosition > 0) {
                historyPosition--;
                textarea.value = history[historyPosition];
                textarea.focus();
                updateButtons();
                return;
            }

            if (action === 'redo' && historyPosition < history.length - 1) {
                historyPosition++;
                textarea.value = history[historyPosition];
                textarea.focus();
                updateButtons();
                return;
            }

            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.slice(start, end);
            let formattedText = selectedText;

            if (action === 'bold') {
                formattedText = '**' + (selectedText || 'bold text') + '**';
            } else if (action === 'italic') {
                formattedText = '*' + (selectedText || 'italic text') + '*';
            } else if (action === 'strikethrough') {
                formattedText = '~~' + (selectedText || 'strikethrough text') + '~~';
            } else if (action === 'link') {
                formattedText = '[' + (selectedText || 'link text') + '](https://example.com)';
            } else if (action === 'heading') {
                formattedText = addPrefix(selectedText || 'Heading', '## ');
            } else if (action === 'quote') {
                formattedText = addPrefix(selectedText || 'Quote', '> ');
            } else if (action === 'bullet-list') {
                formattedText = addPrefix(selectedText || 'List item', '- ');
            } else if (action === 'numbered-list') {
                const listItems = (selectedText || 'List item').split('\n');

                formattedText = listItems.map(function (line, index) {
                    return (index + 1) + '. ' + line;
                }).join('\n');
            } else {
                return;
            }

            textarea.setRangeText(formattedText, start, end, 'select');
            textarea.focus();
            textarea.dispatchEvent(new Event('input', { bubbles: true }));
        });

        updateButtons();
    });
});