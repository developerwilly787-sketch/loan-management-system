<?php
class Borrower extends Model {
    public function getBorrowers() {
        $this->db->query('SELECT borrowers.*, 
                          users.full_name as agentName,
                          borrowers.id as id,
                          borrowers.created_at as created_at
                          FROM borrowers
                          INNER JOIN users
                          ON borrowers.agent_id = users.id
                          ORDER BY borrowers.created_at DESC');

        return $this->db->resultSet();
    }
    
    public function getBorrowersByAgent($agent_id) {
        $this->db->query('SELECT * FROM borrowers WHERE agent_id = :agent_id ORDER BY created_at DESC');
        $this->db->bind(':agent_id', $agent_id);
        return $this->db->resultSet();
    }

    public function addBorrower($data) {
        $this->db->query('INSERT INTO borrowers (full_name, national_id, phone, address, agent_id) VALUES(:name, :national_id, :phone, :address, :agent_id)');
        // Bind values
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':national_id', $data['national_id']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':agent_id', $data['agent_id']);

        // Execute
        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getBorrowerById($id) {
        $this->db->query('SELECT * FROM borrowers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function getBorrowerByNationalId($national_id) {
        $this->db->query('SELECT * FROM borrowers WHERE national_id = :national_id');
        $this->db->bind(':national_id', $national_id);
        
        $row = $this->db->single();

        if($this->db->rowCount() > 0){
            return true;
        } else {
            return false;
        }
    }

    public function updateBorrower($data) {
        $this->db->query('UPDATE borrowers SET full_name = :name, national_id = :national_id, phone = :phone, address = :address WHERE id = :id');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':national_id', $data['national_id']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':id', $data['id']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function deleteBorrower($id) {
        $this->db->query('DELETE FROM borrowers WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
