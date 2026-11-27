<?php
namespace App\Models;

use Core\Model;

/**
 * Indu Printers - Service Catalog Model
 */
class Service extends Model
{
    /**
     * Retrieve all active printing services ordered for display.
     */
    public function getActive(): array
    {
        $stmt = $this->db->query(
            'SELECT id, title, slug, description, icon_class
             FROM services
             WHERE is_active = 1
             ORDER BY sort_order ASC, id ASC'
        );

        return $stmt->fetchAll();
    }
}
