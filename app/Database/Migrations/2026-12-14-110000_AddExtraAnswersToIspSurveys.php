<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddExtraAnswersToIspSurveys extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();
        if ($db->tableExists('isp_surveys') && !$db->fieldExists('extra_answers', 'isp_surveys')) {
            $this->forge->addColumn('isp_surveys', [
                'extra_answers' => [
                    'type'  => 'TEXT',
                    'null'  => true,
                    'after' => 'most_needed_improvement',
                ],
            ]);
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        if ($db->tableExists('isp_surveys') && $db->fieldExists('extra_answers', 'isp_surveys')) {
            $this->forge->dropColumn('isp_surveys', 'extra_answers');
        }
    }
}
