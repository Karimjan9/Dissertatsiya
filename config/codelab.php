<?php

return [
    'execution_driver' => env('CODE_EXECUTION_DRIVER', 'judge0'),
    'max_source_code_length' => env('CODELAB_MAX_SOURCE_CODE_LENGTH', 20000),
    'max_stdin_length' => env('CODELAB_MAX_STDIN_LENGTH', 10000),
];
