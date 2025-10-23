<!DOCTYPE html>
<html>
  <head>

<!-- <script type="text/javascript" src="../js/jquery-migrate-1.2.1.min.js"></script>-->

<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>

<!--<link rel="stylesheet" href="../DataTables/datatables.css" type='text/css' />-->
<link rel="stylessheet" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css" type="text/css" />
<!--	<script src="../DataTables/datatables.js"></script>-->
<style>
body {
  font: 75%/1.45em "Helvetica Neue", HelveticaNeue, Verdana, Arial, Helvetica, sans-serif;
  margin: 0;
  padding: 0;
  color: blue;
  background-color: lightgrey;
}
</style>
	<script>
	
$(document).ready(function() {
    $('#dtMaterialDesignExample').DataTable();
} );

	
</script>
    <meta charset=utf-8 />
    <title>DataTables - JS Bin</title>
  </head>
  <body>
<?php include('../papa/server.php'); ?>

<?php $results = mysqli_query($db, "SELECT 
	`ID`, 
    (Case
		When
			isnull(`Resident_Number`)
		Then
			concat('Enq/',mid(date(now()),3,2),'/',`ID`)
		Else
			(Case
				When
					isnull((select
								`D_Date`
							from
								`Residents`
							where
								`Residents`.`Res_ID` = `Enquiry`.`Resident_Number`))
				Then
					concat('CR/',mid(date(now()),3,2),'/',`Resident_Number`)
				Else
					concat('ER/',mid(date(now()),3,2),'/',`Resident_Number`)
				End)
			End) as `ID_Res_ID`,
	DATE(`EDate`) as `EnqDate`,
    DATE_FORMAT(`EDate`, '%d/%m/%y') as `EDate`,
    (select
		`Cont1_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `CallName`,
    (select
		`Cont1_MNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `ContNumber`,
    (select
		`Cont1_Email`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SEMail`,
    (select
		`Cont1_LLNumber`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SLLNumber`,
    concat(ifnull((select
					`Cont1_MNumber`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none'), ' ',
			ifnull((select
					`Cont1_LLNumber`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none'), ' ',
			ifnull((select
					`Cont1_EMail`
				from
					`Contact_Information`
				where
					`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`), 'none')) as `FullContact`,
	(select
		`Cont2_Name`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `SName`,
	(select
		`Cont2_Relation`
	from
		`Contact_Information`
	where
		`Contact_Information`.`Enq_ID` = `Enquiry`.`ID`) as `Relation`,
	`Referred`,
    (select
		`Platform`
	from
		`Marketing_Platform`
	where
		`Marketing_Platform` = `Marketing_Platform`.`Platform_ID`) as `Marketing`,
	`Marketing_Platform` as `Marketing_Platform` ,
	(select
		`Country`
	from
		`papa`.`Country`
	where
		`Country`.`Country_ID` = `Enquiry`.`Country`) as `Country`,
		`Country` as `Country_ID`,
	(select
		`Region`
	from
		`papa`.`Region`
	where
		`Region`.`Region_ID` = `Enquiry`.`Area`) as `Region`,
	`Area` as `Area`,
	(select
		`Town`
	from
		`papa`.`Town`
	where
		`Town`.`ID` = `Enquiry`.`Town`) as `Town`,
	`Town` as `Town_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`DocSent`) as `DocSent`,
	`DocSent` as `DocSent_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`ProgDesc`) as `ProgDesc`,
	`ProgDesc` as `ProgDescID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`FeesCom`) as `FeesCom`,
	`FeesCom` as `FeesComID`,
	`Fee_Quote` as `FeesQuote`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`FinProb`) as `FinProb`,
	    (select
		`Mediastyle`
	from
		`papa`.`Mediastyle`
	where
		`P_Type` = `Mediastyle`.`ID`) as `Program`,
	`P_Type` as `P_Type`,
		`Male_Female`, 
	`FirstName`, `LastName`, `Age`,
	ifnull(`DOB`, 'Not Supplied') as `DOB`,
	(select
		`Signature_Sponsor`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Sponsor_Sig`,
	concat(`FirstName`, ' ', `LastName`) as `AdmName`,
	(select
		`Desc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `EDesc`,
	(select
		`Previous`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Previous`,
	(select
		`PsychEval`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `PsychEval`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`MedAid`) as `MedAid`,
	(select
		`MedAid`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `MedAid_ID`,
	(select
		`MedAidDesc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as`MedProvider`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Substance`) as `Substance`,
	`Substance` as `Substance_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Persistence`) as `Persistence`,
	`Persistence` as `Persistence_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Social`) as `Social`,
	`Social` as `Social_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Insanity`) as `Obsessive`,
	`Insanity` as `Insanity_ID`,
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Eating`) as `Eating`,
	`Eating` as `Eating_ID`,
	(select
		`Eating_Desc`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as  `EatDesc`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Detox`) as `Detox`,
	`Detox` as `Detox_ID`,
	`DetoxDesc` as `DetoxDesc`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Employed`) as `Employed`,
	`Employed` as `Employed_ID`,
	`EmployedDesc` as `EmpDetail`, 
	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`LegalAction`) as `Legal`,
	`LegalAction` as `Legal_ID`,
	`LegalActionDesc` as `LegalDetail`, 
    	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Keep`) as `Keep`,
	`Keep` as `Keep_ID`,
    	(select
		`Disposition`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Disposition`) as `Disposition`,
	`Disposition` as `Disposition_ID`,
    	(select
		`YNU`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Keep`) as `Keep`,
	(select
		`Notes`
	from
		`papa`.`Medical`
	where
		`Medical`.`Enq_ID` = `Enquiry`.`ID`) as `Notes`,
    ifnull(`Children`,'Unknown') as `Children`,
    `Marital` as `Marital_ID`,
    	(select
		`Marital`
	from
		`papa`.`YNU`
	where
		`YNU`.`ID` = `Enquiry`.`Marital`) as `Marital`
FROM `Enquiry`
-- where isnull(Resident_Number)
order by `ID` desc"); ?>



    <div class="container">

	<table id="dtMaterialDesignExample" class="table table-striped" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th class="th-sm">Date</th>
			<th class="th-sm">Caller</th>
			<th class="th-sm">Contact No, email</th>
			<th class="th-sm">Admission</th>
			<th class="th-sm" colspan="2">Manage</th>
		</tr>
	</thead>
	
	<?php while ($row = mysqli_fetch_array($results)) { ?>
	<tbody>
		<tr>
			<td><?php echo $row['EDate']; ?></td>
			<td><?php echo $row['CallName']; ?></td>
			<td><?php echo $row['FullContact']; ?></td>
			<td><?php echo $row['AdmName']; ?></td>
			<td>
				<a href="index.php?edit=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="editbtn" >Edit</a>
			</td>
			<td>
				<a href="server.php?del=<?php echo $row['ID']; ?>&operator=<?php echo $operator; ?>" class="delbtn">Delete</a>
			</td> 
		</tr>
		</tbody>
	<?php } ?>
	<tfoot>
	<tr>
				<th class="th-sm">Date</th>
			<th class="th-sm">Caller</th>
			<th class="th-sm">Contact No, email</th>
			<th class="th-sm">Admission</th>
			<th class="th-sm" colspan="2">Manage</th>
</tr>
	</tfoot>
</table>
    </div>
  </body>
</html>
