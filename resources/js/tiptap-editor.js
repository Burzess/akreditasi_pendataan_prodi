import { Editor } from "https://esm.sh/@tiptap/core@2.6.6";
import StarterKit from "https://esm.sh/@tiptap/starter-kit@2.6.6";
import Highlight from "https://esm.sh/@tiptap/extension-highlight@2.6.6";
import Underline from "https://esm.sh/@tiptap/extension-underline@2.6.6";
import TextStyle from "https://esm.sh/@tiptap/extension-text-style@2.6.6";
import Bold from "https://esm.sh/@tiptap/extension-bold@2.6.6";
import TextAlign from "https://esm.sh/@tiptap/extension-text-align@2.6.6";

window.addEventListener("load", function () {
    document.querySelectorAll(".editor").forEach((editorElement, index) => {
        const id = editorElement.id || `wysiwyg-${index}`;
        const initialContent = editorElement.dataset.content || "";

        const editor = new Editor({
            element: editorElement,
            extensions: [
                StarterKit.configure({
                    textStyle: false,
                    bold: false,
                }),
                Bold,
                Highlight,
                Underline,
                TextStyle,
                TextAlign.configure({
                    types: ["heading", "paragraph"],
                }),
            ],
            content: initialContent,
            editorProps: {
                attributes: {
                    class: "format lg:format-lg dark:format-invert focus:outline-none format-blue max-w-none",
                },
            },
            onSelectionUpdate: () => updateToolbarState(id, editor),
            onUpdate: () => updateToolbarState(id, editor),
        });

        function updateToolbarState(editorId, editorInstance) {
            toggleButtonState(
                editorId,
                "toggleBoldButton",
                editorInstance.isActive("bold")
            );
            toggleButtonState(
                editorId,
                "toggleItalicButton",
                editorInstance.isActive("italic")
            );
            toggleButtonState(
                editorId,
                "toggleUnderlineButton",
                editorInstance.isActive("underline")
            );
            toggleButtonState(
                editorId,
                "toggleStrikeButton",
                editorInstance.isActive("strike")
            );
            toggleButtonState(
                editorId,
                "toggleHighlightButton",
                editorInstance.isActive("highlight")
            );

            // Alignment
            toggleButtonState(
                editorId,
                "toggleLeftAlignButton",
                editorInstance.isActive({ textAlign: "left" })
            );
            toggleButtonState(
                editorId,
                "toggleCenterAlignButton",
                editorInstance.isActive({ textAlign: "center" })
            );
            toggleButtonState(
                editorId,
                "toggleRightAlignButton",
                editorInstance.isActive({ textAlign: "right" })
            );
            toggleButtonState(
                editorId,
                "toggleJustifyButton",
                editorInstance.isActive({ textAlign: "justify" })
            );
        }

        function toggleButtonState(editorId, buttonId, isActive) {
            const button = document.querySelector(`#${editorId}-${buttonId}`);
            if (button) {
                button.classList.toggle("active", isActive);
            }
        }

        function addButtonListener(editorId, buttonId, command) {
            const button = document.querySelector(`#${editorId}-${buttonId}`);
            if (button) {
                button.addEventListener("click", () => {
                    command();
                    updateToolbarState(editorId, editor);
                });
            }
        }

        addButtonListener(id, "toggleBoldButton", () =>
            editor.chain().focus().toggleBold().run()
        );
        addButtonListener(id, "toggleItalicButton", () =>
            editor.chain().focus().toggleItalic().run()
        );
        addButtonListener(id, "toggleUnderlineButton", () =>
            editor.chain().focus().toggleUnderline().run()
        );
        addButtonListener(id, "toggleStrikeButton", () =>
            editor.chain().focus().toggleStrike().run()
        );
        addButtonListener(id, "toggleHighlightButton", () =>
            editor.chain().focus().toggleHighlight().run()
        );

        document
            .getElementById(`${id}-toggleLeftAlignButton`)
            .addEventListener("click", () => {
                editor.chain().focus().setTextAlign("left").run();
            });
        document
            .getElementById(`${id}-toggleCenterAlignButton`)
            .addEventListener("click", () => {
                editor.chain().focus().setTextAlign("center").run();
            });
        document
            .getElementById(`${id}-toggleRightAlignButton`)
            .addEventListener("click", () => {
                editor.chain().focus().setTextAlign("right").run();
            });
        document
            .getElementById(`${id}-toggleJustifyButton`)
            .addEventListener("click", () => {
                editor.chain().focus().setTextAlign("justify").run();
            });

        const form = document.querySelector(`#form-editor`);
        if (form) {
            form.addEventListener("submit", function (e) {
                e.preventDefault();
                const content = editor.getHTML();
                const hiddenInput = document.getElementById(
                    `${id}-modal-content`
                );
                if (hiddenInput) {
                    hiddenInput.value = content;
                    if (content.trim() === '') {
                        console.log("conteng ga ono");
                        return;
                    }
                }
                this.submit();
            });
        }
    });
});
