<?php

require_once 'common.php';

function make_edit_war_revisions_query() {
    global $end, $namespaces, $sql_usernames, $start;

    // rev_sha1 was removed from the replicas (T389026); content_sha1 on the
    // main slot is its replacement. Filtering to the 'main' role avoids
    // double-counting pages with extra slots (e.g. Commons' mediainfo slot).
    $query = "
        SELECT g.page_id, g.page_title, a.actor_name AS rev_user_text,
            sc.content_sha1, COUNT(*) AS sha1_count
        FROM revision_userindex c
        JOIN actor a ON a.actor_id = c.rev_actor
        INNER JOIN page g ON g.page_id = c.rev_page
        JOIN slots s ON s.slot_revision_id = c.rev_id
        JOIN slot_roles sr ON sr.role_id = s.slot_role_id AND sr.role_name = 'main'
        JOIN content sc ON sc.content_id = s.slot_content_id
        WHERE g.page_namespace IN ($namespaces)
        AND a.actor_name IN ($sql_usernames)
        AND c.rev_timestamp BETWEEN $start AND $end
        GROUP BY g.page_id, a.actor_name, sc.content_sha1
        HAVING COUNT(*) >= 3
    ";
    return $query;
}

if (php_sapi_name() !== 'cli') {
    // usernames/start/end are only set by load_parameters() when present in
    // the request; without this guard a missing one leaves an undefined
    // variable in the query string, which prints a warning before the JSON
    // body and breaks parsing for the caller.
    if (!isset($sql_usernames) || !isset($start) || !isset($end)) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array(
            "success" => false,
            "error" => "Missing required parameter(s): usernames, start, and end are all required."
        ));
        exit;
    }
    echo_query_results(make_edit_war_revisions_query());
}
