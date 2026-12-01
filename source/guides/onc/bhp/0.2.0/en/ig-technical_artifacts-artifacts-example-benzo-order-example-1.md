# package:fhir.onc.bhp@0.2.0 | example-benzo-order-example-1 - FHIR R4

## Example MedicationRequest: benzo-order-example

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
benzo-order-example-1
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
identifier
"
: 
[

{

"
use
"
: 
"
usual
"
,

"
system
"
: 
"
urn:oid:2.16.840.1.113883.19.5.1.798
"
,

"
value
"
: 
"
101888811
"

}

]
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
medicationReference
"
: 
{

"
reference
"
: 
"
Medication/benzo-medication-example-1
"
,

"
display
"
: 
"
lorazepam 0.5 MG Oral Tablet [Ativan]
"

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
,

"
dosageInstruction
"
: 
[

{

"
text
"
: 
"
every 8 hours as needed
"

}

]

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
benzo-order-example-1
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
identifier
>

<
use
value
=
"
usual
"
 />

<
system
value
=
"
urn:oid:2.16.840.1.113883.19.5.1.798
"
 />

<
value
value
=
"
101888811
"
 />

</
identifier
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
medicationReference
>

<
reference
value
=
"
Medication/benzo-medication-example-1
"
 />

<
display
value
=
"
lorazepam 0.5 MG Oral Tablet [Ativan]
"
 />

</
medicationReference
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

<
dosageInstruction
>

<
text
value
=
"
every 8 hours as needed
"
 />

</
dosageInstruction
>

</
MedicationRequest
>


| | |
| :--- | :--- |
| MedicationRequest.id[0] | benzo-order-example-1 |
| MedicationRequest.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-medicationrequest|6.1.0 |
| MedicationRequest.identifier[0].use[0] | usual |
| MedicationRequest.identifier[0].system[0] | urn:oid:2.16.840.1.113883.19.5.1.798 |
| MedicationRequest.identifier[0].value[0] | 101888811 |
| MedicationRequest.status[0] | completed |
| MedicationRequest.intent[0] | order |
| MedicationRequest.medication[0].reference[0] | Medication/benzo-medication-example-1 |
| MedicationRequest.medication[0].display[0] | lorazepam 0.5 MG Oral Tablet [Ativan] |
| MedicationRequest.subject[0].reference[0] | Patient/bh-patient-example |
| MedicationRequest.subject[0].display[0] | James Wolff |
| MedicationRequest.encounter[0].reference[0] | Encounter/ed-encounter-example-1 |
| MedicationRequest.encounter[0].display[0] | Emergency Department |
| MedicationRequest.requester[0].reference[0] | Practitioner/ed-physician-example-1 |
| MedicationRequest.dosageInstruction[0].text[0] | every 8 hours as needed |

