<?php

class EditWarTest extends PHPUnit_Framework_TestCase {

    public function testQuery() {
        load_parameters(array(
            'usernames' => array('Example'),
            'start' => '20220101000000',
            'end' => '20220108000000',
        ));

        $expected = "
                    SELECT g.page_id, g.page_title, a.actor_name AS rev_user_text,
                            sc.content_sha1, COUNT(*) AS sha1_count
                    FROM revision_userindex c
                    JOIN actor a ON a.actor_id = c.rev_actor
                    INNER JOIN page g ON g.page_id = c.rev_page
                    JOIN slots s ON s.slot_revision_id = c.rev_id
                    JOIN slot_roles sr ON sr.role_id = s.slot_role_id AND sr.role_name = 'main'
                    JOIN content sc ON sc.content_id = s.slot_content_id
                    WHERE g.page_namespace IN (0,1,2,3,4,5,10,11,118,119)
                    AND a.actor_name IN ('Example')
                    AND c.rev_timestamp BETWEEN '20220101000000' AND '20220108000000'
                    GROUP BY g.page_id, a.actor_name, sc.content_sha1
                    HAVING COUNT(*) >= 3
        ";
        $query = make_edit_war_revisions_query();
        $this->assertEquals(strip($expected), strip($query));
    }

}