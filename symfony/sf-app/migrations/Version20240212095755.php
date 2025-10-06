<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240212095755 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(
            "
CREATE VIEW logs_hp_to_igor_detail AS
SELECT
    'HP_TO_IGOR' AS 'flux',
    log_igor.created_at AS date,
    course.id AS course_mw_id,
    log_hp.action,

    CASE WHEN log_igor.is_success=true THEN
             'SUCCESS'
         ELSE
             'FAILED'
        END AS status,

    course.igor_uid AS course_igor_uid,
    teacher.igor_uid AS teacher_igor_uid,
    CASE WHEN teacher.id IS NOT NULL THEN
             CONCAT(teacher.name,' ',teacher.first_name)
        END AS teacher_display_name,
    CASE WHEN teacher.id IS NOT NULL THEN
             CONCAT(contract.igor_uid,'-',contract.amendment_contract_number)
        END AS contract_igor_uid,
    course.start_at AS start_at,
    course.stop_at AS stop_at,

    log_igor.payload AS igor_payload,
    log_igor.response AS igor_response

    FROM log_course_igor_sync log_igor

INNER JOIN log_course_hp_sync log_hp ON log_igor.log_course_hp_sync_id = log_hp.id
INNER JOIN course ON log_hp.course_id = course.id
LEFT JOIN teacher ON course.teacher_id = teacher.id
LEFT JOIN contract ON course.contract_id = contract.id
ORDER BY course_id ASC, log_igor.created_at DESC
;
            "
        );

        $this->addSql(
            "
CREATE VIEW logs_hp_to_igor AS 
SELECT
    'HP_TO_IGOR' AS 'flux',
    log_hp.created_at AS date,
    course.id AS course_mw_id,
    log_hp.action,

    CASE WHEN log_igor.is_success=true THEN
             'SUCCESS'
        ELSE
            'FAILED'
        END AS status,

    course.igor_uid AS course_igor_uid,
    teacher.igor_uid AS teacher_igor_uid,
    CASE WHEN teacher.id IS NOT NULL THEN
             CONCAT(teacher.name,' ',teacher.first_name)
        END AS teacher_display_name,
    CASE WHEN teacher.id IS NOT NULL THEN
             CONCAT(contract.igor_uid,'-',contract.amendment_contract_number)
        END AS contract_igor_uid,
    course.start_at AS start_at,
    course.stop_at AS stop_at,
    log_hp.payload AS hp_payload,
    log_igor.payload AS igor_payload,
    log_igor.response AS igor_response

FROM log_course_igor_sync log_igor
         JOIN (
    SELECT log_course_hp_sync_id, MAX(created_at) AS max_created_at
    FROM log_course_igor_sync
    GROUP BY log_course_hp_sync_id
) max_li ON log_igor.log_course_hp_sync_id = max_li.log_course_hp_sync_id AND log_igor.created_at = max_li.max_created_at
INNER JOIN log_course_hp_sync log_hp ON log_igor.log_course_hp_sync_id = log_hp.id
INNER JOIN course ON log_hp.course_id = course.id
         LEFT JOIN teacher ON course.teacher_id = teacher.id
         LEFT JOIN contract ON course.contract_id = contract.id
UNION
SELECT
    'HP_TO_IGOR' AS 'flux',
    log_hp.created_at AS date,
    course.id AS course_mw_id,
    log_hp.action,
    'PENDING' AS status,

    course.igor_uid AS course_igor_uid,
    teacher.igor_uid AS teacher_igor_uid,
    CASE WHEN teacher.id IS NOT NULL THEN
             CONCAT(teacher.name,' ',teacher.first_name)
        END AS teacher_display_name,
    CASE WHEN teacher.id IS NOT NULL THEN
             CONCAT(contract.igor_uid,'-',contract.amendment_contract_number)
        END AS contract_igor_uid,
    course.start_at AS start_at,
    course.stop_at AS stop_at,
    log_hp.payload AS hp_payload,
    log_igor.payload AS igor_payload,
    log_igor.response AS igor_response

FROM log_course_hp_sync log_hp
         INNER JOIN course ON log_hp.course_id = course.id
         LEFT JOIN teacher ON course.teacher_id = teacher.id
         LEFT JOIN contract ON course.contract_id = contract.id
         LEFT JOIN log_course_igor_sync log_igor ON log_hp.id = log_igor.log_course_hp_sync_id
WHERE log_igor.id IS NULL;
"
        );

        $this->addSql(
            "
CREATE VIEW logs_igor_to_hp AS SELECT
    'IgorToMw' AS 'flux',
    CASE
        WHEN last_view IS NULL THEN first_view
        ELSE first_view
    END AS 'date',
    classname AS igorObject,
    igor_uid AS igorUid,
    CONCAT(message,' ',attrib_name, ' with igorUid ', value) AS message
FROM log_igor_import

UNION

## log soap
SELECT
    'MwToHp' AS 'flux',
    log_hp_soap.created_at AS date,
    CASE
        WHEN log_hp_soap.student_id IS NOT NULL THEN 'student'
        WHEN log_hp_soap.teacher_id IS NOT NULL THEN 'teacher'
        WHEN log_hp_soap.td_id IS NOT NULL THEN 'td'
        WHEN log_hp_soap.promotion_id IS NOT NULL THEN 'promotion'
        WHEN log_hp_soap.classroom_id IS NOT NULL THEN 'classroom'
        WHEN log_hp_soap.classroom_category_id IS NOT NULL THEN 'classroomCategory'
        WHEN log_hp_soap.course_id IS NOT NULL THEN 'courseCategory'
        WHEN log_hp_soap.course_module_id IS NOT NULL THEN 'courseModule'
        ELSE 'unknown'
        END AS igorObject,
    CASE
        WHEN log_hp_soap.student_id IS NOT NULL THEN student.igor_uid
        WHEN log_hp_soap.teacher_id IS NOT NULL THEN teacher.igor_uid
        WHEN log_hp_soap.td_id IS NOT NULL THEN td.igor_uid
        WHEN log_hp_soap.promotion_id IS NOT NULL THEN promotion.igor_uid
        WHEN log_hp_soap.classroom_id IS NOT NULL THEN classroom.igor_uid
        WHEN log_hp_soap.classroom_category_id IS NOT NULL THEN classroom_category.igor_uid
        WHEN log_hp_soap.course_id IS NOT NULL THEN course.igor_uid
        WHEN log_hp_soap.course_module_id IS NOT NULL THEN course_module.igor_uid
        END AS igorUid,
    message
FROM log_hp_soap
left join student on log_hp_soap.student_id = student.id
left join teacher on log_hp_soap.teacher_id = teacher.id
left join class_group td on log_hp_soap.td_id = td.id and td.type='Td'
left join class_group promotion on log_hp_soap.promotion_id = promotion.id and promotion.type='Promotion'
left join classroom on log_hp_soap.classroom_id = classroom.id
left join classroom_category on log_hp_soap.classroom_category_id = classroom_category.id
left join course on log_hp_soap.course_id = course_id
left join course_module on log_hp_soap.course_module_id = course_module.id;
"
        );
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP VIEW logs_hp_to_igor_detail');
        $this->addSql('DROP VIEW logs_hp_to_igor');
        $this->addSql('DROP VIEW logs_igor_to_hp');
    }
}
