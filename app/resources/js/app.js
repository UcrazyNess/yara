import { Editor } from '@tiptap/core';
import './post-editor';


window.io = io;
window.Echo = new Echo({
    broadcaster: 'socket.io',
    host: window.location.hostname + ':8080',
});


window.Echo.channel('chat').listen('MessageSent', (e) => {
    console.log('Message received', e);
});
import StarterKit from '@tiptap/starter-kit';
import Image from '@tiptap/extension-image';
import TextAlign from '@tiptap/extension-text-align';
import Placeholder from '@tiptap/extension-placeholder';

window.createTiptapEditor = (element, { content, placeholder, onUpdate }) => {
    return new Editor({
        element,
        content: content || '',
        editorProps: {
            attributes: {
                class: 'prose prose-sm dark:prose-invert max-w-none min-h-[220px] p-4 focus:outline-none text-start',
                dir: 'rtl',
            },
        },
        extensions: [
            StarterKit.configure({
                link: {
                    openOnClick: false,
                },
            }),
            Image.configure({ HTMLAttributes: { class: 'rounded-2xl max-h-96 mx-auto my-4' } }),
            TextAlign.configure({ types: ['heading', 'paragraph'] }),
            Placeholder.configure({ placeholder: placeholder || 'متن مقاله را بنویسید...' }),
        ],
        onUpdate({ editor }) {
            onUpdate(editor.isEmpty ? '' : editor.getHTML());
        },
    });
};

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allow your team to quickly build robust real-time web applications.
 */

import './echo';
