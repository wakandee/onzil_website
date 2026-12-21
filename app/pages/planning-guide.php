<p class="eyebrow">Before you arrange materials or site work</p>
<h1>Plan Your Delivery and Site Preparation</h1>
<p class="lead">Prepare the details ONZIL needs to review building materials, transport and site services in the Kisii area.</p>
<p>You can enquire before every detail is settled. Explain what you know, what is still undecided and when the work is needed. ONZIL will confirm availability and arrangements after reviewing your requirements.</p>
<nav class="service-jump-links" aria-label="Planning guide topics">
<a href="#materials-list">Materials and quantities</a>
<a href="#delivery-access">Location and access</a>
<a href="#truck-and-equipment">Trucks and equipment</a>
<a href="#confirm-arrangements">Before you book</a>
<a href="#prepare-enquiry">Prepare your enquiry</a>
</nav>

<section class="content-section" id="materials-list" aria-labelledby="materials-list-title">
<h2 id="materials-list-title">Prepare your materials list</h2>
<p>List each material separately so the supply and delivery requirements can be reviewed together.</p>
<ul>
<li>Give the material name and any type, size or grade specified by your builder or project professional.</li>
<li>Include the quantity and unit from your materials list, if known. Keep different materials on separate lines.</li>
<li>If you are unsure about an item or quantity, describe the stage of work and ask what information is needed.</li>
<li>Say whether you need supply, transport of material already arranged elsewhere, or both.</li>
</ul>
<p>Keep the enquiry consistent with your project's specifications. Available material options, quantities and delivery arrangements are confirmed directly with ONZIL.</p>
</section>

<section class="content-section access-checklist" id="delivery-access" aria-labelledby="delivery-access-title">
<h2 id="delivery-access-title">Describe the route and site access</h2>
<p>Start with the town or nearby landmark and the site location. For material collection, include the collection point as well as the destination.</p>
<ul class="access-grid">
<li><strong>Approach route</strong><span>Describe narrow sections, steep slopes, rough roads or soft ground, including any changes after rain.</span></li>
<li><strong>Entrance and overhead restrictions</strong><span>Mention narrow gates, low branches, overhead cables or other restrictions you know about.</span></li>
<li><strong>Space at the site</strong><span>Describe room for the vehicle to turn and where the materials are intended to be placed.</span></li>
<li><strong>Site contact</strong><span>Identify who can discuss the location, access and receiving arrangements with ONZIL.</span></li>
</ul>
<p>Share these observations before agreeing on delivery. ONZIL confirms the vehicle and access arrangements after review. For a quick reminder, see the existing <a href="<?= e(site_url($config, '/transport-and-equipment') . '#site-access') ?>">site access checklist</a>.</p>
</section>

<section class="content-section" id="truck-and-equipment" aria-labelledby="truck-and-equipment-title">
<h2 id="truck-and-equipment-title">Explain the transport or equipment task</h2>
<p>For tipper hire, describe what needs to be moved, the collection and delivery points and your preferred timing. Ask ONZIL to confirm vehicle suitability and load arrangements for that enquiry.</p>
<p>You can select a model when starting the conversation:</p>
<div class="contact-links">
<?php foreach ($business['trucks'] as $guideTruck): ?>
<a class="button secondary" href="<?= e(site_url($config, '/contact') . '?' . http_build_query(['service' => 'transport-tippers', 'truck' => $guideTruck['id']])) ?>">Enquire About <?= e(str_replace(' tipper truck', '', $guideTruck['name'])) ?></a>
<?php endforeach; ?>
</div>
<p>For excavation, loading, concrete mixing or vibrator services, describe the work, site location and expected timing. For formwork materials, share the items or requirements specified for your project. Ask what equipment, materials and any operator arrangements are included before agreeing on the work.</p>
<p><a href="<?= e(site_url($config, '/transport-and-equipment')) ?>">Explore transport and equipment services</a> or <a href="<?= e(site_url($config, '/tipper-truck-hire')) ?>">read about FVZ and FVR90 enquiries</a>.</p>
</section>

<section class="content-section" id="confirm-arrangements" aria-labelledby="confirm-arrangements-title">
<h2 id="confirm-arrangements-title">Confirm the arrangements before booking</h2>
<p>Use ONZIL's response to check the details together:</p>
<ol>
<li>The material descriptions and quantities, or the agreed scope of site work.</li>
<li>The collection point, destination and receiving contact.</li>
<li>What is included in supply, transport or equipment arrangements.</li>
<li>The quotation, payment arrangements and agreed delivery or work schedule.</li>
<li>Any access restrictions still awaiting review.</li>
</ol>
<p>A preferred date in an enquiry is a request; the schedule is agreed when ONZIL confirms it. If the location, timing or access conditions change, tell ONZIL so the arrangements can be reviewed.</p>
</section>

<section class="content-section info-panel" id="prepare-enquiry" aria-labelledby="prepare-enquiry-title">
<h2 id="prepare-enquiry-title">Bring the details into one enquiry</h2>
<p>Include the material or task, quantity if known, location, access notes, preferred timing and your contact details. Add any questions that remain open.</p>
<div class="contact-links">
<?php
$guideDraft = implode("\n", ['Hello ONZIL, I would like to discuss materials, delivery or site work.',
    'Material or service:', 'Quantity, if known:', 'Collection point, if applicable:',
    'Site town or nearby landmark:', 'Site location and access notes:', 'Preferred timing:', 'Site contact name and phone:', 'Questions to confirm:']);
if ($guideWhatsapp = whatsapp_url($business, $guideDraft)):
?>
<a class="button" href="<?= e($guideWhatsapp) ?>">Start a WhatsApp Draft</a>
<?php endif; ?>
<a class="button secondary" href="<?= e(site_url($config, '/contact')) ?>">Contact ONZIL</a>
</div>
<p>The WhatsApp draft contains prompts for your details. Complete it and review the message before sending. <a href="<?= e(site_url($config, '/faqs')) ?>">Read the FAQs</a> for more ordering and delivery questions.</p>
</section>

<section class="content-section" aria-labelledby="guide-services-title">
<h2 id="guide-services-title">Find details for your service</h2>
<?php require __DIR__ . '/../partials/service-summary.php'; ?>
</section>

<?php require __DIR__ . '/../partials/buying-guides.php'; ?>
