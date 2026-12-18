<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Datagrid
    |--------------------------------------------------------------------------
    |
    | Saved views: where a table keeps the views people save, how many each of
    | them may keep per table, and how long the reference in a shared link is.
    | The model needs the columns `public_ref`, `user_id`, `section`, `name`, a
    | boolean `is_default` and a json `payload`.
    |
    | Preferences: what a person chose for a table — its columns and whatever
    | else its schema declares. The model needs the columns `user_id`, `section`,
    | `key` and a json `value`, unique per person, section and key.
    |
    */
    'datagrid' => [
        'view_profiles' => [
            'model' => 'App\\Models\\DatatableViewProfile',
            'max_per_section' => 50,
            'ref_length' => 10,
        ],

        'preferences' => [
            'model' => 'App\\Models\\DatatablePreference',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    |
    | How many hits a single source may contribute to one answer, the longest
    | query the endpoint accepts, and how many recently opened hits are kept
    | per user.
    |
    */
    'search' => [
        'limit_per_source' => 6,
        'max_query_length' => 100,
        'recent_limit' => 8,
    ],

    /*
    |--------------------------------------------------------------------------
    | File manager
    |--------------------------------------------------------------------------
    */
    'filemanager' => [

        /*
        | The name of the route the application hosts the file manager page at. Search hits and
        | the page's own links are built from it.
        */
        'page_route' => 'files',

        /*
        | A Gate ability checked for the page and every endpoint, on top of whatever middleware
        | the application puts on its routes. Null lets every signed-in user in.
        */
        'ability' => null,

        /*
        | The model that uploads files, creates folders and writes comments. Null uses the model of
        | the default auth provider. Its `name` attribute is shown as owner and comment author.
        */
        'user_model' => null,

        /*
        | The attribute of the user model holding a profile picture URL, shown in the owner and
        | author chips. Null shows the initial of the name instead.
        */
        'user_avatar_attribute' => null,

        'table_prefix' => 'filemanager_',

        /*
        | The drives shown in the folder tree, in this order; the first is opened by default. Each
        | names a Laravel disk the application defines, and may ask for a Gate ability to be seen
        | and for `write_ability` to be changed — without it the drive is read-only for that user.
        | Helper data (thumbnails, extracted text) is kept on the same disk in a hidden directory
        | at its root.
        |
        | `mode` is `virtual` (default: the package owns the disk, folders live in the database,
        | files under hashed paths) or `direct` (the drive shows the real directory tree below
        | `root` on the disk; changes are made on the disk itself, changes from outside are picked
        | up when a folder is opened and by `cape:files-scan`).
        */
        'volumes' => [
            'files' => ['name' => 'Files', 'disk' => env('FILEMANAGER_DISK', 'filemanager'), 'ability' => null, 'write_ability' => null],
        ],

        /*
        | Days an item stays in the trash before `cape:files-purge-trash` deletes it for good; null
        | keeps it until the trash is emptied by hand.
        */
        'trash_days' => 30,

        /*
        | Copying and moving between drives. Null lets everyone who may write to both drives do it.
        */
        'transfer_ability' => null,

        /*
        | Every file gets a directory of its own, named by an md5 of the salt and its id, so
        | directories cannot be guessed. Never change the salt once files are stored.
        */
        'hash_salt' => env('FILEMANAGER_HASH_SALT', env('MEDIA_HASH_SALT')),

        /*
        | Text inside files is extracted after upload so search can find it: PDFs (poppler tools
        | pdftotext and pdftoppm), plain text, Word, Excel, PowerPoint and OpenDocument files. With
        | tesseract installed, scanned PDFs and images are read by text recognition in these
        | languages.
        */
        'extract_text' => true,

        'ocr' => true,

        'ocr_languages' => 'eng',

        'max_upload_kilobytes' => 512000,
    ],

];
