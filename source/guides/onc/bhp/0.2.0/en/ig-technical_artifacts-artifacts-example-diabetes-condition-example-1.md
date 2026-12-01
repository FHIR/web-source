# package:fhir.onc.bhp@0.2.0 | example-diabetes-condition-example-1 - FHIR R4

## Example Condition: diabetes-condition-example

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
diabetes-condition-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-condition-problems-health-concerns|6.1.0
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
active
"
,

"
display
"
: 
"
Active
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
problem-list-item
"
,

"
display
"
: 
"
Problem List Item
"

}

]
,

"
text
"
: 
"
Problem List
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
444110003
"
,

"
display
"
: 
"
Type II diabetes mellitus well controlled
"

}
,

{

"
system
"
: 
"
http://hl7.org/fhir/sid/icd-10-cm
"
,

"
code
"
: 
"
E11.9
"
,

"
display
"
: 
"
Type 2 diabetes mellitus without complications
"

}

]
,

"
text
"
: 
"
Type 2 Diabetes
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
2020-01-01
"
,

"
recordedDate
"
: 
"
2024-02-01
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
diabetes-condition-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-condition-problems-health-concerns|6.1.0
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
active
"
 />

<
display
value
=
"
Active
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
problem-list-item
"
 />

<
display
value
=
"
Problem List Item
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
Problem List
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
444110003
"
 />

<
display
value
=
"
Type II diabetes mellitus well controlled
"
 />

</
coding
>

<
coding
>

<
system
value
=
"
http://hl7.org/fhir/sid/icd-10-cm
"
 />

<
code
value
=
"
E11.9
"
 />

<
display
value
=
"
Type 2 diabetes mellitus without complications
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
Type 2 Diabetes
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
2020-01-01
"
 />

<
recordedDate
value
=
"
2024-02-01
"
 />

</
Condition
>


| | |
| :--- | :--- |
| Condition.id[0] | diabetes-condition-example-1 |
| Condition.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-condition-problems-health-concerns|6.1.0 |
| Condition.clinicalStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/condition-clinical |
| Condition.clinicalStatus[0].coding[0].code[0] | active |
| Condition.clinicalStatus[0].coding[0].display[0] | Active |
| Condition.verificationStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/condition-ver-status |
| Condition.verificationStatus[0].coding[0].version[0] | 4.0.0 |
| Condition.verificationStatus[0].coding[0].code[0] | confirmed |
| Condition.verificationStatus[0].coding[0].display[0] | Confirmed |
| Condition.verificationStatus[0].text[0] | Confirmed |
| Condition.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/condition-category |
| Condition.category[0].coding[0].code[0] | problem-list-item |
| Condition.category[0].coding[0].display[0] | Problem List Item |
| Condition.category[0].text[0] | Problem List |
| Condition.code[0].coding[0].system[0] | http://snomed.info/sct |
| Condition.code[0].coding[0].code[0] | 444110003 |
| Condition.code[0].coding[0].display[0] | Type II diabetes mellitus well controlled |
| Condition.code[0].coding[1].system[0] | http://hl7.org/fhir/sid/icd-10-cm |
| Condition.code[0].coding[1].code[0] | E11.9 |
| Condition.code[0].coding[1].display[0] | Type 2 diabetes mellitus without complications |
| Condition.code[0].text[0] | Type 2 Diabetes |
| Condition.subject[0].reference[0] | Patient/bh-patient-example |
| Condition.subject[0].display[0] | James Wolff |
| Condition.onset[0] | 2020-01-01 |
| Condition.recordedDate[0] | 2024-02-01 |

