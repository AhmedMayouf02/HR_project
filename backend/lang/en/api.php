<?php

// Error messages for every API response that is not a validation error.
return [
    'errors' => [
        400 => 'The request is not valid.',
        401 => 'Please log in first.',
        403 => 'You do not have permission to do this.',
        404 => 'The requested item was not found.',
        405 => 'This request method is not allowed.',
        409 => 'The request conflicts with existing data.',
        419 => 'Your session has expired. Refresh the page and try again.',
        429 => 'Too many attempts. Wait a moment and try again.',
        500 => 'Something went wrong on the server. Try again later.',
        503 => 'The service is unavailable right now. Try again later.',
        'default' => 'An unexpected error occurred.',
    ],
];
