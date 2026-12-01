# package:fhir.onc.bhp@0.2.0 | example-metformin-discharge-med-example-1 - FHIR R4

## Example MedicationRequest: metformin-discharge-med-example

{

"
resourceType
"
: 
"
MedicationRequest
"
,

"
id
"
: 
"
metformin-discharge-med-example-1
"
,

"
meta
"
: 
{

"
profile
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0
"

]

}
,

"
status
"
: 
"
completed
"
,

"
intent
"
: 
"
order
"
,

"
category
"
: 
[

{

"
coding
"
: 
[

{

"
system
"
: 
"
http://terminology.hl7.org/CodeSystem/medicationrequest-category
"
,

"
code
"
: 
"
discharge
"
,

"
display
"
: 
"
Discharge
"

}

]

}

]
,

"
medicationCodeableConcept
"
: 
{

"
coding
"
: 
[

{

"
system
"
: 
"
http://www.nlm.nih.gov/research/umls/rxnorm
"
,

"
code
"
: 
"
1043563
"
,

"
display
"
: 
"
24 HR metformin hydrochloride 1000 MG / saxagliptin 2.5 MG Extended Release Oral Tablet
"

}

]

}
,

"
subject
"
: 
{

"
reference
"
: 
"
Patient/bh-patient-example
"
,

"
display
"
: 
"
James Wolff
"

}
,

"
encounter
"
: 
{

"
reference
"
: 
"
Encounter/ed-encounter-example-1
"
,

"
display
"
: 
"
Emergency Department
"

}
,

"
requester
"
: 
{

"
reference
"
: 
"
Practitioner/ed-physician-example-1
"

}

}

<
MedicationRequest
xmlns
=
"
http://hl7.org/fhir
"
>

<
id
value
=
"
metformin-discharge-med-example-1
"
 />

<
meta
>

<
profile
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0
"
 />

</
meta
>

<
status
value
=
"
completed
"
 />

<
intent
value
=
"
order
"
 />

<
category
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/medicationrequest-category
"
 />

<
code
value
=
"
discharge
"
 />

<
display
value
=
"
Discharge
"
 />

</
coding
>

</
category
>

<
medicationCodeableConcept
>

<
coding
>

<
system
value
=
"
http://www.nlm.nih.gov/research/umls/rxnorm
"
 />

<
code
value
=
"
1043563
"
 />

<
display
value
=
"
24 HR metformin hydrochloride 1000 MG / saxagliptin 2.5 MG Extended Release Oral Tablet
"
 />

</
coding
>

</
medicationCodeableConcept
>

<
subject
>

<
reference
value
=
"
Patient/bh-patient-example
"
 />

<
display
value
=
"
James Wolff
"
 />

</
subject
>

<
encounter
>

<
reference
value
=
"
Encounter/ed-encounter-example-1
"
 />

<
display
value
=
"
Emergency Department
"
 />

</
encounter
>

<
requester
>

<
reference
value
=
"
Practitioner/ed-physician-example-1
"
 />

</
requester
>

</
MedicationRequest
>


| | |
| :--- | :--- |
| MedicationRequest.id[0] | metformin-discharge-med-example-1 |
| MedicationRequest.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0 |
| MedicationRequest.status[0] | completed |
| MedicationRequest.intent[0] | order |
| MedicationRequest.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/medicationrequest-category |
| MedicationRequest.category[0].coding[0].code[0] | discharge |
| MedicationRequest.category[0].coding[0].display[0] | Discharge |
| MedicationRequest.medication[0].coding[0].system[0] | http://www.nlm.nih.gov/research/umls/rxnorm |
| MedicationRequest.medication[0].coding[0].code[0] | 1043563 |
| MedicationRequest.medication[0].coding[0].display[0] | 24 HR metformin hydrochloride 1000 MG / saxagliptin 2.5 MG Extended Release Oral Tablet |
| MedicationRequest.subject[0].reference[0] | Patient/bh-patient-example |
| MedicationRequest.subject[0].display[0] | James Wolff |
| MedicationRequest.encounter[0].reference[0] | Encounter/ed-encounter-example-1 |
| MedicationRequest.encounter[0].display[0] | Emergency Department |
| MedicationRequest.requester[0].reference[0] | Practitioner/ed-physician-example-1 |

