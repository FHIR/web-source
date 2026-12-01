# package:fhir.onc.bhp@0.2.0 | example-grief-condition-example-1 - FHIR R4

## Example Condition: grief-condition-example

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
grief-condition-example-1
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
http://hl7.org/fhir/us/core/CodeSystem/condition-category
"
,

"
code
"
: 
"
health-concern
"
,

"
display
"
: 
"
Health Concern
"

}

]
,

"
text
"
: 
"
Health Concern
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
723914003
"
,

"
display
"
: 
"
Prolonged grief disorder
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
F43.81
"
,

"
display
"
: 
"
Prolonged grief disorder
"

}

]
,

"
text
"
: 
"
Prolonged grief disorder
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
grief-condition-example-1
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
http://hl7.org/fhir/us/core/CodeSystem/condition-category
"
 />

<
code
value
=
"
health-concern
"
 />

<
display
value
=
"
Health Concern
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
Health Concern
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
723914003
"
 />

<
display
value
=
"
Prolonged grief disorder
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
F43.81
"
 />

<
display
value
=
"
Prolonged grief disorder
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
Prolonged grief disorder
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
| Condition.id[0] | grief-condition-example-1 |
| Condition.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-condition-problems-health-concerns|6.1.0 |
| Condition.clinicalStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/condition-clinical |
| Condition.clinicalStatus[0].coding[0].code[0] | active |
| Condition.clinicalStatus[0].coding[0].display[0] | Active |
| Condition.verificationStatus[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/condition-ver-status |
| Condition.verificationStatus[0].coding[0].version[0] | 4.0.0 |
| Condition.verificationStatus[0].coding[0].code[0] | confirmed |
| Condition.verificationStatus[0].coding[0].display[0] | Confirmed |
| Condition.verificationStatus[0].text[0] | Confirmed |
| Condition.category[0].coding[0].system[0] | http://hl7.org/fhir/us/core/CodeSystem/condition-category |
| Condition.category[0].coding[0].code[0] | health-concern |
| Condition.category[0].coding[0].display[0] | Health Concern |
| Condition.category[0].text[0] | Health Concern |
| Condition.category[1].coding[0].system[0] | http://hl7.org/fhir/us/core/CodeSystem/us-core-category |
| Condition.category[1].coding[0].code[0] | sdoh |
| Condition.category[1].coding[0].display[0] | SDOH |
| Condition.category[1].text[0] | Social Determinants Of Health |
| Condition.code[0].coding[0].system[0] | http://snomed.info/sct |
| Condition.code[0].coding[0].code[0] | 723914003 |
| Condition.code[0].coding[0].display[0] | Prolonged grief disorder |
| Condition.code[0].coding[1].system[0] | http://hl7.org/fhir/sid/icd-10-cm |
| Condition.code[0].coding[1].code[0] | F43.81 |
| Condition.code[0].coding[1].display[0] | Prolonged grief disorder |
| Condition.code[0].text[0] | Prolonged grief disorder |
| Condition.subject[0].reference[0] | Patient/bh-patient-example |
| Condition.subject[0].display[0] | James Wolff |
| Condition.onset[0] | 2007-12-14 |
| Condition.recordedDate[0] | 2007-12-14T15:15:07+00:00 |

