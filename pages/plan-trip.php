<?php
require_once dirname(__DIR__).'/includes/auth.php';require_once dirname(__DIR__).'/includes/db.php';require_login();
$destinations=$pdo->query('SELECT destination_id,name,category_name,detail_url,latitude,longitude FROM destinations ORDER BY category_name,name')->fetchAll();$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['trip_name']??'');$start=$_POST['start_date']??'';$end=$_POST['end_date']??'';$desc=trim($_POST['description']??'');$travelerName=trim($_POST['traveler_name']??'');$travelerEmail=strtolower(trim($_POST['traveler_email']??''));$travelerPhone=trim($_POST['traveler_phone']??'');$homeCity=trim($_POST['home_city']??'');$startingPoint=trim($_POST['starting_point']??'');$specialRequests=trim($_POST['special_requests']??'');$travelerCount=max(1,min(30,(int)($_POST['traveler_count']??1)));$budget=trim($_POST['budget_per_person']??'');$travelStyle=trim($_POST['travel_style']??'Adventure & waterfalls');$transport=trim($_POST['transport_preference']??'Mixed transport');$pace=trim($_POST['travel_pace']??'Balanced');$interests=trim($_POST['interests']??'');$ids=array_values(array_unique(array_filter(array_map('intval',$_POST['destinations']??[]))));
 $dayMap=json_decode($_POST['day_map']??'{}',true);if(!is_array($dayMap))$dayMap=[];
 $a=DateTime::createFromFormat('Y-m-d',$start);$b=DateTime::createFromFormat('Y-m-d',$end);
 if($name===''||mb_strlen($name)>160)$errors[]='Enter a trip name (up to 160 characters).';
 if(!$a||!$b||$a->format('Y-m-d')!==$start||$b->format('Y-m-d')!==$end||$end<$start)$errors[]='Choose a valid date range.';
 if($travelerName===''||mb_strlen($travelerName)>120)$errors[]='Enter the lead traveler full name.';
 if(!filter_var($travelerEmail,FILTER_VALIDATE_EMAIL))$errors[]='Enter a valid traveler email address.';
 if($travelerPhone===''||mb_strlen($travelerPhone)>40)$errors[]='Enter a contact number.';
 if($startingPoint==='')$errors[]='Enter your preferred starting point.';
 if(!$ids)$errors[]='Select at least one destination.';
 if(count($ids)>60)$errors[]='You can select up to 60 destinations.';
 if(!$errors){$pdo->beginTransaction();try{$q=$pdo->prepare('INSERT INTO trip_plans(user_id,trip_name,start_date,end_date,description,traveler_name,traveler_email,traveler_phone,home_city,starting_point,special_requests,traveler_count,budget_per_person,travel_style,transport_preference,travel_pace,interests) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');$q->execute([current_user()['user_id'],$name,$start,$end,$desc,$travelerName,$travelerEmail,$travelerPhone,$homeCity,$startingPoint,$specialRequests,$travelerCount,$budget,$travelStyle,$transport,$pace,$interests]);$tripId=$pdo->lastInsertId();$insert=$pdo->prepare('INSERT INTO trip_plan_destinations(trip_id,destination_id,day_number,visit_order,planned_time,notes) SELECT ?,destination_id,?,?,?,? FROM destinations WHERE destination_id=?');foreach($ids as $i=>$id){$day=min(max(1,(int)($dayMap[(string)$id]??($i+1))),max(1,(int)$a->diff($b)->days+1));$insert->execute([$tripId,$day,$i+1,null,null,$id]);}$pdo->commit();flash('success','Your trip itinerary has been saved.');redirect_to('/Cebu/pages/my-trips.php');}catch(Throwable $e){$pdo->rollBack();error_log($e->getMessage());$errors[]='The trip could not be saved. Please check your selected destinations.';}}
}
$pageTitle='Plan Your Cebu Trip';
$user=current_user();
?><?php require dirname(__DIR__).'/includes/page-shell.php';?>
<section class="stn-panel trip-builder">
  <div class="trip-heading"><span class="eyebrow">MAKE IT YOUR OWN</span><h1>Plan your Cebu <em>adventure</em></h1><p class="stn-muted">Tell us how you want to travel, then add the lead traveler's information.</p></div>
  <?php foreach($errors as $x): ?><div class="stn-alert stn-alert-error"><?= e($x) ?></div><?php endforeach; ?>
  <div class="trip-steps" aria-label="Trip planning steps"><span class="trip-step is-active" data-step-indicator="1">01 <b>Trip preferences</b></span><span class="trip-step" data-step-indicator="2">02 <b>Traveler information</b></span></div>
  <form class="stn-form trip-wizard" method="post" id="tripWizard"><?= csrf_field() ?>
    <section class="trip-step-panel is-active" data-step-panel="1">
      <div class="stn-grid">
        <label>Trip name<input name="trip_name" maxlength="160" required placeholder="e.g. Cebu summer adventure" value="<?=e($_POST['trip_name']??$_GET['trip_name']??'')?>"></label>
        <label>Travel style<select name="travel_style"><option>Adventure & waterfalls</option><option>Beaches & islands</option><option>Culture & heritage</option><option>Food & local experiences</option><option>Nature & relaxation</option><option>Mixed experiences</option></select></label>
        <label>Start date<input type="date" name="start_date" required value="<?=e($_POST['start_date']??'')?>"></label>
        <label>End date<input type="date" name="end_date" required value="<?=e($_POST['end_date']??'')?>"></label>
        <label>Number of travelers<input type="number" name="traveler_count" min="1" max="30" value="<?=e($_POST['traveler_count']??'1')?>" required></label>
        <label>Estimated budget per person<select name="budget_per_person"><option value="">Choose a budget</option><option>Under ₱2,000</option><option>₱2,000–₱5,000</option><option>₱5,000–₱10,000</option><option>₱10,000–₱20,000</option><option>₱20,000+</option></select></label>
        <label>Transportation preference<select name="transport_preference"><option>Mixed transport</option><option>Public transport</option><option>Private vehicle</option><option>Motorcycle</option><option>Walking where practical</option></select></label>
        <label>Travel pace<select name="travel_pace"><option>Balanced</option><option>Relaxed</option><option>Adventure-packed</option></select></label>
      </div>
      <label>Travel interests<input name="interests" maxlength="500" placeholder="Beaches, waterfalls, local food, heritage..." value="<?=e($_POST['interests']??'')?>"></label>
      <label>Trip notes (optional)<textarea name="description" maxlength="3000" placeholder="Anything else we should consider?"><?=e($_POST['description']??'')?></textarea></label>
      <input type="hidden" name="day_map" id="dayMapInput" value="{}">
      <label>Choose destinations<select id="tripDestinations" name="destinations[]" multiple size="9" required><?php foreach($destinations as $d): ?><option value="<?= (int)$d['destination_id'] ?>" <?= (int)($_GET['destination_id']??0)===(int)$d['destination_id'] ? 'selected' : '' ?> data-lat="<?= e($d['latitude']) ?>" data-lng="<?= e($d['longitude']) ?>" data-slug="<?= e(pathinfo(parse_url($d['detail_url'], PHP_URL_PATH), PATHINFO_FILENAME)) ?>"><?= e($d['category_name'].' — '.$d['name']) ?></option><?php endforeach; ?></select></label>
      <div id="tripMap" class="trip-map"></div><p class="stn-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple destinations. You can also use the AI draft below.</p>
      <div class="trip-actions"><span></span><button class="stn-btn" type="button" data-next-step>Continue to traveler information →</button></div>
    </section>
    <section class="trip-step-panel" data-step-panel="2" hidden>
      <h2>Traveler information</h2><p class="stn-muted">We use these details to organize your itinerary. This does not confirm a paid booking.</p>
      <div class="stn-grid">
        <label>Lead traveler full name<input name="traveler_name" maxlength="120" required value="<?=e($_POST['traveler_name']??$user['full_name']??'')?>"></label>
        <label>Email address<input type="email" name="traveler_email" required value="<?=e($_POST['traveler_email']??$user['email']??'')?>"></label>
        <label>Contact number<input type="tel" name="traveler_phone" maxlength="40" required placeholder="e.g. 09XX XXX XXXX" value="<?=e($_POST['traveler_phone']??'')?>"></label>
        <label>Home city / current location<input name="home_city" maxlength="150" placeholder="e.g. Cebu City" value="<?=e($_POST['home_city']??'')?>"></label>
        <label>Preferred starting point<input name="starting_point" maxlength="255" required placeholder="Where should your trip begin?" value="<?=e($_POST['starting_point']??'')?>"></label>
      </div>
      <label>Special requests (optional)<textarea name="special_requests" maxlength="2000" placeholder="Dietary preferences, accessibility considerations, or other requests..."><?=e($_POST['special_requests']??'')?></textarea></label>
      <div class="trip-privacy-note">Your information is attached to this trip plan and is not used to change your account profile.</div>
      <div class="trip-actions"><button class="stn-btn stn-btn-secondary" type="button" data-prev-step>← Back to preferences</button><button class="stn-btn" type="submit">Create and save my trip →</button></div>
    </section>
  </form>
</section>
<section class="stn-panel" id="ai-itinerary"><h2>AI-assisted itinerary suggestion</h2><p class="stn-muted">Generate a draft from the website's destination knowledge base. Review suggestions before saving; this is not a reservation.</p><div class="stn-form"><label>Number of days<input id="aiDays" type="number" min="1" max="14" value="3"></label><label>Travel interests<input id="aiInterests" maxlength="500" placeholder="Beaches, waterfalls, culture, food..."></label><label>Preferred destinations (optional)<select id="aiPreferred" multiple size="5"><?php foreach($destinations as $d): ?><option value="<?= e(pathinfo(parse_url($d['detail_url'],PHP_URL_PATH),PATHINFO_FILENAME)) ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></label><button class="stn-btn" type="button" id="generateItinerary">Generate AI draft</button><p id="aiItineraryStatus" class="stn-muted" role="status"></p><div id="aiItineraryPreview"></div></div></section>
<script>
(()=>{const panels=[...document.querySelectorAll('[data-step-panel]')],indicators=[...document.querySelectorAll('[data-step-indicator]')];let step=1;function show(n){step=n;panels.forEach(p=>{const active=Number(p.dataset.stepPanel)===n;p.hidden=!active;p.classList.toggle('is-active',active)});indicators.forEach(i=>i.classList.toggle('is-active',Number(i.dataset.stepIndicator)===n));if(n===2){const map=document.getElementById('tripMap');if(map)map.style.pointerEvents='none';}}document.querySelector('[data-next-step]')?.addEventListener('click',()=>{const panel=document.querySelector('[data-step-panel="1"]');const required=[...panel.querySelectorAll('input[required],select[required]')];for(const field of required){if(!field.reportValidity())return;}if(!document.getElementById('tripDestinations').selectedOptions.length){alert('Please select at least one destination.');return;}show(2)});document.querySelector('[data-prev-step]')?.addEventListener('click',()=>show(1));})();
</script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(()=>{const el=document.getElementById('tripMap'),select=document.getElementById('tripDestinations');if(!el||!select||!window.L)return;const map=L.map(el).setView([10.3157,123.8854],8);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap contributors'}).addTo(map);let markers=[];function refresh(){markers.forEach(m=>map.removeLayer(m));markers=[];const bounds=[];[...select.selectedOptions].forEach(o=>{const lat=Number(o.dataset.lat),lng=Number(o.dataset.lng);if(Number.isFinite(lat)&&Number.isFinite(lng)&&lat&&lng){markers.push(L.marker([lat,lng]).addTo(map).bindPopup(o.textContent));bounds.push([lat,lng]);}});if(bounds.length)map.fitBounds(bounds,{padding:[25,25],maxZoom:12});}select.addEventListener('change',refresh);setTimeout(()=>map.invalidateSize(),150);})();
</script>
<script>
(()=>{const btn=document.getElementById('generateItinerary');if(!btn)return;btn.addEventListener('click',async()=>{const status=document.getElementById('aiItineraryStatus'),preview=document.getElementById('aiItineraryPreview'),select=document.getElementById('tripDestinations'),days=Number(document.getElementById('aiDays').value),preferred=[...document.getElementById('aiPreferred').selectedOptions].map(o=>o.value);status.textContent='Generating a draft...';preview.textContent='';btn.disabled=true;try{const r=await fetch('/Cebu/ai/itinerary.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({days,interests:document.getElementById('aiInterests').value,preferred})});const data=await r.json();if(!data.success)throw new Error(data.error||'Could not generate itinerary.');const map={};select.querySelectorAll('option').forEach(o=>o.selected=false);data.itinerary.forEach(item=>{const option=[...select.options].find(o=>o.dataset.slug===item.destination_id);if(option){option.selected=true;map[option.value]=item.day;}});document.getElementById('dayMapInput').value=JSON.stringify(map);const groups={};data.itinerary.forEach(item=>(groups[item.day]??=[]).push(item));Object.keys(groups).sort((a,b)=>a-b).forEach(day=>{const h=document.createElement('h3');h.textContent='Day '+day;preview.appendChild(h);groups[day].forEach(item=>{const p=document.createElement('p');p.textContent=item.name+' — '+item.activity+(item.notes?' · '+item.notes:'');preview.appendChild(p);});});status.textContent=data.notice+' Selected destinations have been added to the form. Review them and click Save itinerary.';}catch(e){status.textContent=e.message;}finally{btn.disabled=false;}});})();
</script>
<?php require dirname(__DIR__).'/includes/page-end.php'; ?>
