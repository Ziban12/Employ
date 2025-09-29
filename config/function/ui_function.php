<?php

function card_box_withcol ($width_col = 'col-12', $card_header_color = '', $font_size = '20px', $card_header_title_color = '', $card_header_title = '')
{
	echo '
	
		<div class="'.$width_col.'"> 
			<div class="card">
				<div class="card-header" style="background: '.$card_header_color.';">
					<p class="card-title" style=" font-weight :bold; font-size: '.$font_size.'; color:'.$card_header_title_color.';">'.$card_header_title.'</hp>
				</div>						
				<div class="card-body">
	';
}

function card_box_withcol_end()
{
	echo '
				</div> 
			</div>
		</div>		  
	 
	';
}

function card_box($card_header_color='',$font_size='',$card_header_title_color='',$card_header_title='')
{
	echo '
	<div class="card">
		<div class="card-header" style="background: '.$card_header_color.';">
			<center><p class="card-title" style=" font-weight :bold; font-size: '.$font_size.'; color:'.$card_header_title_color.';">'.$card_header_title.'</p></center>
		</div>						
		<div class="card-body">
	';
}

function card_box_end()
{
	echo '
		</div> 
	</div> 
	';
}			

function box_dashboard ($box_column = '', $box_color = '', $font_color ='', $title = '', $linked = '', $data_color = '', $data = '')
{
	echo '	
	<div class="col-'.$box_column.'">			
		<div class="small-box" style="background : '.$box_color.'">
		  <div class="inner">
		  <center><label style="font-size: 20px; color: '.$font_color.';">'.$title.'</label>
			<h1 style="font-weight: bold; font-size: 50px; color: '.$data_color.';">'.$data.'</h1></center>				
		  </div>		  
		  <a href="'.$linked.'" class="small-box-footer">Lihat <i class="fas fa-arrow-circle-right"></i></a>
		</div>
	</div>
	';
}

function breadcumb($row_size, $caption_parent, $caption_child, $dashboard_link)
{
	echo '
	<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-'.$row_size.'">	
          <div class="col-sm-6">
            <h4>'.$caption_parent.'</h4>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="'.$dashboard_link.'">Dashboard</a></li>
              <li class="breadcrumb-item active">'.$caption_child.'</li>
            </ol>
          </div>
        </div>
      </div>
    </section>
	';
}

function item_deklarasi($title, $nama_demam, $nama_batuk, $nama_nelan, $nama_sesak, $nama_pegal, $nama_penciuman, $nama_perasa)
{
	echo '
		<div class="form-group">					
		<hr>
			<label style="color:blue;"><strong>'.$title.'</strong></label>
			<div>
				<div class="custom-control custom-checkbox custom-control-inline">
					<input name="'.$nama_demam.'" id="'.$nama_demam.'" type="checkbox" class="custom-control-input" value="1">
					<label for="'.$nama_demam.'" class="custom-control-label">Demam</label>
				</div>
				<div class="custom-control custom-checkbox custom-control-inline">
					<input name="'.$nama_batuk.'" id="'.$nama_batuk.'" type="checkbox" class="custom-control-input" value="1">
					<label for="'.$nama_batuk.'" class="custom-control-label">Batuk</label>
				</div>
				<div class="custom-control custom-checkbox custom-control-inline">
					<input name="'.$nama_nelan.'" id="'.$nama_nelan.'" type="checkbox" class="custom-control-input" value="1">
					<label for="'.$nama_nelan.'" class="custom-control-label">Sakit Nelan</label>
				</div>
				<div class="custom-control custom-checkbox custom-control-inline">
					<input name="'.$nama_sesak.'" id="'.$nama_sesak.'" type="checkbox" class="custom-control-input" value="1">
					<label for="'.$nama_sesak.'" class="custom-control-label">Sesak Napas</label>
				</div>
				<div class="custom-control custom-checkbox custom-control-inline">
					<input name="'.$nama_pegal.'" id="'.$nama_pegal.'" type="checkbox" class="custom-control-input" value="1">
					<label for="'.$nama_pegal.'" class="custom-control-label">Badan Pegal</label>
				</div>
				<div class="custom-control custom-checkbox custom-control-inline">
					<input name="'.$nama_penciuman.'" id="'.$nama_penciuman.'" type="checkbox" class="custom-control-input" value="1">
					<label for="'.$nama_penciuman.'" class="custom-control-label">Gangguan Indra Penciuman</label>
				</div>
				<div class="custom-control custom-checkbox custom-control-inline">
					<input name="'.$nama_perasa.'" id="'.$nama_perasa.'" type="checkbox" class="custom-control-input" value="1">
					<label for="'.$nama_perasa.'" class="custom-control-label">Gangguan Indra Perasa</label>
				</div>
			</div>
		</div>
	';
}


function box_dashboard_ga ($box_column = '', $box_color = '', $font_color ='', $title = '', $linked = '', $data_color = '', $data = [])
{
	echo '	
	<div class="col-'.$box_column.'">
		<a href="'.$linked.'" class="small-box-footer">
			<div class="small-box" style="background : '.$box_color.'">
			<div class="inner">
			<center class="mx-4">
				<label style="font-size: 20px; color: '.$font_color.';">'.$title.'</label>
				<div class="d-flex justify-content-center">
					<div class="mx-3">
						<h1 class="mx-2" style="font-weight: bold; font-size: 18px; color: '.$font_color.';">Temuan Baru</h1>
						<h1 class="mx-5" style="font-weight: bold; font-size: 50px; color: '.$data_color.';">'.$data['TotalTemuanBaru'].'</h1>
					</div>
					<div class="mx-3">
						<h1 class="mx-2" style="font-weight: bold; font-size: 18px; color: '.$font_color.';">On Progress</h1>
						<h1 class="mx-5" style="font-weight: bold; font-size: 50px; color: '.$data_color.';">'.$data['TotalProgress'].'</h1>
					</div>
				<div>
			</center>
			</div>		  
			<div style="background: rgba(0,0,0,.15);color: #fff;text-align: center;">Lihat <i class="fas fa-arrow-circle-right"></i></div>
			</div>
		</a>
	</div>
	';
}

function sidebar_2layer($accessID, $pathName, $iconParent, $titleParent, $iconPath, $className, $conn)
{
	echo 
	'
	<li class="nav-item has-treeview">
		<a href="'.$pathName.'" class="nav-link" style="color:yellow;">
			'.$iconParent.'
			<p>'.$titleParent.$iconPath.'</p>
		</a>
		
		<ul class="nav '.$className.'">';
			$child = "SELECT * FROM [PORTAL].[System].[UserMenuLines] WHERE AccessID = '$accessID' AND CF_Active = 1 ORDER BY OrderNo ASC";
			$child_stmt = sqlsrv_query($conn, $child);
			while($child_result = sqlsrv_fetch_array($child_stmt, SQLSRV_FETCH_ASSOC)) {

			echo 
			'<li class="nav-item '.$child_result['ClassName'].'">
				<a href="'.$child_result['PathName'].'" class="nav-link" style="color:#4dff88;">
					'.$child_result['iConName'].'
					<p>'.$child_result['TitleName'].'</p>
				</a>						
			</li>';

			}
		
		echo '</ul>	
	</li>';

}

function sidebar($groupID, $parentPath, $parentIcon, $parentTitle, $parentIconPath, $parentClass, $conn)
{
	echo
	'
		<li class="nav-item has-treeview">
			<a href="'.$parentPath.'" class="nav-link" style="color:white;">
				'.$parentIcon.'
				<p>'.$parentTitle.$parentIconPath.'</p>
			</a>
		
			<ul class="nav '.$parentClass.'">';
				$child = "SELECT * FROM [PORTAL].[System].[UserMenuLines] WHERE  GroupID = '$groupID' AND CF_Active = 1 ORDER BY OrderNo ASC";
				$child_stmt = sqlsrv_query($conn, $child);
				while($child_result = sqlsrv_fetch_array($child_stmt, SQLSRV_FETCH_ASSOC)) {
					$AceessID = $child_result['AccessID'];
					echo 
					'<li class="nav-item '.$child_result['ClassName'].'">
						<a href="'.$child_result['PathName'].'" class="nav-link" style="color:#4dff88;">
							'.$child_result['iConName'].'
							<p>'.$child_result['TitleName'].$child_result['iConPath'].'</p>
						</a>

						<ul class="nav nav-treeview">';
						$sub_child = "SELECT * FROM [PORTAL].[System].[UserMenuSubLines] WHERE AccessID = '$AceessID' AND CF_Active = 1 ORDER BY OrderNo ASC";
						$sub_child_stmt = sqlsrv_query($conn, $sub_child);
						while($sub_child_result = sqlsrv_fetch_array($sub_child_stmt, SQLSRV_FETCH_ASSOC)) {

							echo
							'<li class="nav-item">
								<a href="'.$sub_child_result['PathName'].'" class="nav-link" style="color:yellow;">
									'.$sub_child_result['iConName'].'
									<p>'.$sub_child_result['TitleName'].'</p>
								</a>
							</li>';
						}
						echo
						'</ul>
						
					</li>';
				}
			echo 
			'</ul>		
		</li>';
}


?>
