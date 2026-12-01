# package:fhir.onc.bhp@0.2.0 | example-depression-condition-example-1 - FHIR R4

## Example Condition: depression-condition-example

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
depression-condition-example-1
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
Problem List Item
"

}
,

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
http://hl7.org/fhir/us/core/CodeSystem/us-core-category
"
,

"
code
"
: 
"
sdoh
"
,

"
display
"
: 
"
SDOH
"

}

]
,

"
text
"
: 
"
Social Determinants Of Health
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
310496002
"
,

"
display
"
: 
"
Moderate depression (disorder)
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
F32.A
"
,

"
display
"
: 
"
Depression, unspecified
"

}

]
,

"
text
"
: 
"
Depression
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
depression-condition-example-1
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
Problem List Item
"
 />

</
category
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
http://hl7.org/fhir/us/core/CodeSystem/us-core-category
"
 />

<
code
value
=
"
sdoh
"
 />

<
display
value
=
"
SDOH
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
Social Determinants Of Health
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
310496002
"
 />

<
display
value
=
"
Moderate depression (disorder)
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
F32.A
"
 />

<
display
value
=
"
Depression, unspecified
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
Depression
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

</
Condition
>


| | |
| :--- | :--- |
| Condition.id[0] | depression-condition-example-1 |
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
| Condition.category[0].text[0] | Problem List Item |
| Condition.category[1].coding[0].system[0] | http://hl7.org/fhir/us/core/CodeSystem/us-core-category |
| Condition.category[1].coding[0].code[0] | sdoh |
| Condition.category[1].coding[0].display[0] | SDOH |
| Condition.category[1].text[0] | Social Determinants Of Health |
| Condition.code[0].coding[0].system[0] | http://snomed.info/sct |
| Condition.code[0].coding[0].code[0] | 310496002 |
| Condition.code[0].coding[0].display[0] | Moderate depression (disorder) |
| Condition.code[0].coding[1].system[0] | http://hl7.org/fhir/sid/icd-10-cm |
| Condition.code[0].coding[1].code[0] | F32.A |
| Condition.code[0].coding[1].display[0] | Depression, unspecified |
| Condition.code[0].text[0] | Depression |
| Condition.subject[0].reference[0] | Patient/bh-patient-example |
| Condition.subject[0].display[0] | James Wolff |

