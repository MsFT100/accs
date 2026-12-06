<?php
$contact_url  = site_url('contact.php?service=' . rawurlencode('Policy Development Services'));
$discuss_url  = $contact_url . '&solution=' . rawurlencode('Policy Development Services');
$proposal_url = $contact_url . '&intent=proposal';
?>

<section class="page-hero">
	<div class="container">
		<p class="kicker">Consulting service</p>
		<h1>Policy Development Services</h1>
		<p>Developing Policies. Strengthening Governance. Improving Organisational Performance.</p>
	</div>
</section>

<section class="section">
	<div class="container about-grid">
		<div>
			<p class="kicker">Policy that works</p>
			<h2>Practical Policy Frameworks for Stronger Institutions</h2>
			<p class="lead">At Africa Centre for Corporate Studies (ACCS), we support organisations in developing, reviewing and updating policies that provide clear direction, promote accountability, strengthen governance and enhance operational effectiveness.</p>
			<p>We work with organisations to develop practical, relevant and well-structured policy frameworks aligned with their institutional objectives, operational requirements and applicable standards.</p>
			<div class="section-actions">
				<a class="btn btn--green" href="<?php echo e($discuss_url); ?>">Discuss Your Requirements</a>
				<a class="link-arrow" href="#policy-approach">See our approach</a>
			</div>
		</div>
		<div class="about-image">
			<img src="<?php echo e(image('conference')); ?>" alt="Stakeholders consulting on organisational policy development" loading="lazy">
		</div>
	</div>
</section>

<section class="section section--tinted" id="policy-services">
	<div class="container">
		<div class="section-intro">
			<div>
				<p class="kicker">Our services</p>
				<h2>Support Across the Policy Lifecycle</h2>
			</div>
			<p class="lead">From a first policy framework to a full review of existing documents, we provide structured support at every stage.</p>
		</div>

		<div class="policy-grid">
			<article class="policy-card" id="policy-development">
				<div class="policy-card__head">
					<span class="policy-card__number">01</span>
					<h3>Policy Development</h3>
				</div>
				<ul>
					<li>Development of new organisational and institutional policies.</li>
					<li>Preparation of policy frameworks and supporting guidelines.</li>
					<li>Alignment of policies with organisational mandates and strategic objectives.</li>
				</ul>
			</article>

			<article class="policy-card" id="policy-review">
				<div class="policy-card__head">
					<span class="policy-card__number">02</span>
					<h3>Policy Review and Updating</h3>
				</div>
				<ul>
					<li>Assessment of existing policies for relevance and effectiveness.</li>
					<li>Identification of policy gaps, inconsistencies and implementation challenges.</li>
					<li>Revision and updating of outdated policies.</li>
				</ul>
			</article>

			<article class="policy-card" id="policy-frameworks">
				<div class="policy-card__head">
					<span class="policy-card__number">03</span>
					<h3>Policy Frameworks and Procedures</h3>
				</div>
				<ul>
					<li>Development of policy implementation guidelines.</li>
					<li>Preparation of standard operating procedures (SOPs), where required.</li>
					<li>Clarification of roles, responsibilities and accountability frameworks.</li>
				</ul>
			</article>

			<article class="policy-card" id="policy-implementation">
				<div class="policy-card__head">
					<span class="policy-card__number">04</span>
					<h3>Policy Implementation Support</h3>
				</div>
				<ul>
					<li>Guidance on policy adoption and institutionalisation.</li>
					<li>Staff sensitisation and policy awareness programmes.</li>
					<li>Development of policy implementation and monitoring frameworks.</li>
				</ul>
			</article>
		</div>
	</div>
</section>

<section class="section section--dark" id="policy-approach">
	<div class="container">
		<div class="section-intro">
			<div>
				<p class="kicker">Our approach</p>
				<h2>Consultative, Structured and Practical</h2>
			</div>
			<p class="lead">Our approach is consultative and structured, with the aim of ensuring that policy documents reflect the organisation&rsquo;s context, operational realities and institutional objectives.</p>
		</div>

		<div class="process-grid">
			<article class="process-step">
				<span>01</span>
				<h3>Needs assessment</h3>
				<p>Organisational needs assessment and policy gap analysis.</p>
			</article>
			<article class="process-step">
				<span>02</span>
				<h3>Stakeholder consultation</h3>
				<p>Stakeholder consultations and information gathering.</p>
			</article>
			<article class="process-step">
				<span>03</span>
				<h3>Policy drafting</h3>
				<p>Policy drafting and development.</p>
			</article>
			<article class="process-step">
				<span>04</span>
				<h3>Review and validation</h3>
				<p>Review, validation and stakeholder feedback.</p>
			</article>
			<article class="process-step">
				<span>05</span>
				<h3>Finalisation</h3>
				<p>Finalisation and submission of policy documents.</p>
			</article>
			<article class="process-step">
				<span>06</span>
				<h3>Implementation guidance</h3>
				<p>Implementation guidance and staff sensitisation, where required.</p>
			</article>
		</div>
	</div>
</section>

<section class="section section--tinted">
	<div class="container audience-grid">
		<div>
			<p class="kicker">Who we serve</p>
			<h2>Organisations Seeking Stronger Governance</h2>
			<p class="lead">Our services may be relevant to public sector institutions and government agencies, private companies, NGOs and development organisations, professional associations, educational institutions, SMEs and other organisations seeking to strengthen their governance and operational frameworks.</p>
		</div>
		<ul class="audience-tags">
			<li>Public sector institutions &amp; government agencies</li>
			<li>Private companies</li>
			<li>NGOs &amp; development organisations</li>
			<li>Professional associations</li>
			<li>Educational institutions</li>
			<li>SMEs</li>
			<li>Other organisations</li>
		</ul>
	</div>
</section>

<section class="section section--dark" id="engage">
	<div class="container policy-cta">
		<div>
			<p class="kicker">Engage ACCS</p>
			<h2>Let&rsquo;s Strengthen Your Policy Framework</h2>
			<p>Whether an organisation requires a new policy framework, a review of existing policies or support in strengthening institutional governance, ACCS can discuss the organisation&rsquo;s needs and propose an appropriate assignment.</p>
		</div>
		<div class="policy-cta__actions">
			<a class="btn btn--gold" href="<?php echo e($discuss_url); ?>">Contact ACCS</a>
			<a class="btn btn--outline" href="<?php echo e($proposal_url); ?>">Request a Proposal</a>
		</div>
	</div>
</section>
