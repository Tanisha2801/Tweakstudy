/* Starts the CKEditor on <textarea id="editor">.
 * Replaces initSample() from the CKEditor demo file (ckeditor/samples/js/sample.js),
 * which was removed because the demo folder should not be on a live server. */
var initSample = (function () {
    var wysiwygareaAvailable = !!CKEDITOR.plugins.get('wysiwygarea');
    return function () {
        var editorElement = CKEDITOR.document.getById('editor');
        if (!editorElement) {
            return;
        }
        if (wysiwygareaAvailable) {
            CKEDITOR.replace('editor');
        } else {
            editorElement.setAttribute('contenteditable', 'true');
            CKEDITOR.inline('editor');
        }
    };
})();
