<?php
$file=$_REQUEST['file'];
$download = 'http://www.sghometuitions.com/'.$file; // the link to your download file

   $filepath =  $download;

        // Process download
      
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filepath));
            flush(); // Flush system output buffer
            readfile($filepath);
            die();
			
  
?>

  
