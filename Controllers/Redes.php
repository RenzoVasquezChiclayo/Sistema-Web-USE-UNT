
<?php

// controllers/RedesSocialesController.php
class redes extends Controllers {
    public function __construct() 
    {
        parent::__construct();
        
    }
    public function redes()
	{
		$data['page_id'] = 4;
		$data['page_tag'] = "Redes";
		$data['page_title'] = "Redes Sociales";
		$data['page_name'] = "Redes Sociales";
		$data['page_content'] = "Redes Sociales";
		$this->views->getView($this, "redes", $data);
	}
}

?>