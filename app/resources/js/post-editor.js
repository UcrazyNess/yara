import { Editor } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import TextAlign from '@tiptap/extension-text-align';
import { Placeholder } from '@tiptap/extensions';

window.createPostEditor = (element, { content = '', placeholder = '', onUpdate = () => {} } = {}) =>
    new Editor({
        element,
        content,
        textDirection: 'auto',
        extensions: [
            StarterKit.configure({
                heading: { levels: [2, 3] },
                link: { openOnClick: false, defaultProtocol: 'https' },
            }),
            Image,
            TextAlign.configure({ types: ['heading', 'paragraph'] }),
            Placeholder.configure({ placeholder }),
        ],
        editorProps: {
            attributes: { role: 'textbox', 'aria-multiline': 'true', 'aria-label': 'متن پست' },
        },
        onUpdate: ({ editor }) => onUpdate(editor.isEmpty ? '' : editor.getHTML()),
    });
