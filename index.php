<?php
// WordPress.com serves this legacy directory before WordPress loads Yoast.
$destination = 'https://investingstats.scheplick.com/';
$query = http_build_query( $_GET, '', '&', PHP_QUERY_RFC3986 );
if ( '' !== $query ) {
    $destination .= '?' . $query;
}
header( 'Location: ' . $destination, true, 301 );
exit;
