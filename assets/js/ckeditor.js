const {
    ClassicEditor,
    AutoLink,
    Autosave,
    BlockQuote,
    Bold,
    Essentials,
    Heading,
    HorizontalLine,
    Italic,
    Link,
    List,
    Paragraph,
    SpecialCharacters,
    SpecialCharactersArrows,
    SpecialCharactersCurrency,
    SpecialCharactersEssentials,
    SpecialCharactersLatin,
    SpecialCharactersMathematical,
    SpecialCharactersText,
    Strikethrough,
    Subscript,
    Superscript,
    TodoList,
    Underline
} = window.CKEDITOR;

const LICENSE_KEY =
    'eyJhbGciOiJFUzI1NiJ9.eyJleHAiOjE3ODQwNzM1OTksImp0aSI6IjU5YjJmZGI5LWM1N2EtNGVkNC04MmQyLTFiNmEwYTkwY2I1ZCIsInVzYWdlRW5kcG9pbnQiOiJodHRwczovL3Byb3h5LWV2ZW50LmNrZWRpdG9yLmNvbSIsImRpc3RyaWJ1dGlvbkNoYW5uZWwiOlsiY2xvdWQiLCJkcnVwYWwiXSwiZmVhdHVyZXMiOlsiRFJVUCIsIkUyUCIsIkUyVyJdLCJ2YyI6IjdiMDk1ZmYwIn0.ZS5u3kK7UsyS-Lfdk1b7jAokUhOd7QbX4rixFGayI_vedPbNjanHMZIddDjnXXNd45UfDqQkYQtqexRFtr8k9Q';

const editorConfig = {
    toolbar: {
        items: [
            'undo',
            'redo',
            '|',
            'heading',
            '|',
            'bold',
            'italic',
            'underline',
            'strikethrough',
            'subscript',
            'superscript',
            '|',
            'specialCharacters',
            'horizontalLine',
            'link',
            'blockQuote',
            '|',
            'bulletedList',
            'numberedList',
            'todoList'
        ],
        shouldNotGroupWhenFull: false
    },
    plugins: [
        AutoLink,
        Autosave,
        BlockQuote,
        Bold,
        Essentials,
        Heading,
        HorizontalLine,
        Italic,
        Link,
        List,
        Paragraph,
        SpecialCharacters,
        SpecialCharactersArrows,
        SpecialCharactersCurrency,
        SpecialCharactersEssentials,
        SpecialCharactersLatin,
        SpecialCharactersMathematical,
        SpecialCharactersText,
        Strikethrough,
        Subscript,
        Superscript,
        TodoList,
        Underline
    ],
    licenseKey: LICENSE_KEY,
    link: {
        addTargetToExternalLinks: true,
        defaultProtocol: 'https://',
        decorators: {
            toggleDownloadable: {
                mode: 'manual',
                label: 'Downloadable',
                attributes: {
                    download: 'file'
                }
            }
        }
    },
    placeholder: 'Type or paste your item description here!'
};

// Track editors for each row
let editorCount = 1;
const editors = {};

// Initialize CKEditor for the first row
ClassicEditor
    .create(document.querySelector('#editor'), editorConfig)
    .then(editor => {
        editors['editor'] = editor;
    })
    .catch(error => {
        console.error(error.stack);
    });
