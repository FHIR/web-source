# package:fhir.onc.bhp@0.2.0 | example-panic-attack-condition-example-1 - FHIR R4

## Example Condition: panic-attack-condition-example

{

"
resourceType
"
: 
"
Condition
"
,

"
id
"
: 
"
panic-attack-condition-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-condition-encounter-diagnosis|6.1.0
"

]

}
,

"
clinicalStatus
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
http://terminology.hl7.org/CodeSystem/condition-clinical
"
,

"
code
"
: 
"
inactive
"
,

"
display
"
: 
"
Inactive
"

}

]

}
,

"
verificationStatus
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
http://terminology.hl7.org/CodeSystem/condition-ver-status
"
,

"
version
"
: 
"
4.0.0
"
,

"
code
"
: 
"
confirmed
"
,

"
display
"
: 
"
Confirmed
"

}

]
,

"
text
"
: 
"
Confirmed
"

}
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
http://terminology.hl7.org/CodeSystem/condition-category
"
,

"
code
"
: 
"
encounter-diagnosis
"
,

"
display
"
: 
"
Encounter Diagnosis
"

}

]
,

"
text
"
: 
"
Encounter Diagnosis
"

}

]
,

"
code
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
http://snomed.info/sct
"
,

"
code
"
: 
"
225624000
"
,

"
display
"
: 
"
Panic attack (finding)
"

}

]
,

"
text
"
: 
"
Panic Attack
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
onsetDateTime
"
: 
"
2007-12-14
"
,

"
abatementDateTime
"
: 
"
2007-12-14
"
,

"
recordedDate
"
: 
"
2007-12-14T15:15:07+00:00
"

}

<
Condition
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
panic-attack-condition-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-condition-encounter-diagnosis|6.1.0
"
 />

</
meta
>

<
clinicalStatus
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/condition-clinical
"
 />

<
code
value
=
"
inactive
"
 />

<
display
value
=
"
Inactive
"
 />

</
coding
>

</
clinicalStatus
>

<
verificationStatus
>

<
coding
>

<
system
value
=
"
http://terminology.hl7.org/CodeSystem/condition-ver-status
"
 />

<
version
value
=
"
4.0.0
"
 />

<
code
value
=
"
confirmed
"
 />

<
display
value
=
"
Confirmed
"
 />

</
coding
>

<
text
value
=
"
Confirmed
"
 />

</
verificationStatus
>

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
http://terminology.hl7.org/CodeSystem/condition-category
"
 />

<
code
value
=
"
encounter-diagnosis
"
 />

<
display
value
=
"
Encounter Diagnosis
"
 />

</
coding
>

<
text
value
=
"
Encounter Diagnosis
"
 />

</
category
>

<
code
>

<
coding
>

<
system
value
=
"
http://snomed.info/sct
"
 />

<
code
value
=
"
225624000
"
 />

<
display
value
=
"
Panic attack (finding)
"
 />

</
coding
>

<
text
value
=
"
Panic Attack
"
 />

</
code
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
onsetDateTime
value
=
"
2007-12-14
"
 />

<
abatementDateTime
value
=
"
2007-12-14
"
 />

<
recordedDate
value
=
"
2007-12-14T15:15:07+00:00
"
 />

</
Condition
>


| | |
| :--- | :--- |
| Condition.id[0] | panic-attack-condition-example-1 |
| Condition.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-condition-encounter-diagnosis|6.1.0 |
| Condition.clinicalStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/condition-clinical |
| Condition.clinicalStatus[0].coding[0].code[0] | inactive |
| Condition.clinicalStatus[0].coding[0].display[0] | Inactive |
| Condition.verificationStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/condition-ver-status |
| Condition.verificationStatus[0].coding[0].version[0] | 4.0.0 |
| Condition.verificationStatus[0].coding[0].code[0] | confirmed |
| Condition.verificationStatus[0].coding[0].display[0] | Confirmed |
| Condition.verificationStatus[0].text[0] | Confirmed |
| Condition.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/condition-category |
| Condition.category[0].coding[0].code[0] | encounter-diagnosis |
| Condition.category[0].coding[0].display[0] | Encounter Diagnosis |
| Condition.category[0].text[0] | Encounter Diagnosis |
| Condition.code[0].coding[0].system[0] | http://snomed.info/sct |
| Condition.code[0].coding[0].code[0] | 225624000 |
| Condition.code[0].coding[0].display[0] | Panic attack (finding) |
| Condition.code[0].text[0] | Panic Attack |
| Condition.subject[0].reference[0] | Patient/bh-patient-example |
| Condition.subject[0].display[0] | James Wolff |
| Condition.onset[0] | 2007-12-14 |
| Condition.abatement[0] | 2007-12-14 |
| Condition.recordedDate[0] | 2007-12-14T15:15:07+00:00 |

