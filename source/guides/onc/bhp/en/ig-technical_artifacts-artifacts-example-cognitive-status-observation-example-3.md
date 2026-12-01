# package:fhir.onc.bhp@0.2.0 | example-cognitive-status-observation-example-3 - FHIR R4

## Example Observation: cognitive-status-observation-example

{

"
resourceType
"
: 
"
Observation
"
,

"
id
"
: 
"
cognitive-status-observation-example-3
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-screening-assessment|6.1.0
"

]

}
,

"
status
"
: 
"
final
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
http://terminology.hl7.org/CodeSystem/observation-category
"
,

"
code
"
: 
"
survey
"
,

"
display
"
: 
"
Survey
"

}

]
,

"
text
"
: 
"
Survey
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
cognitive-status
"
,

"
display
"
: 
"
Cognitive Status
"

}

]
,

"
text
"
: 
"
Cognitive Status Category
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
http://loinc.org
"
,

"
code
"
: 
"
72107-6
"
,

"
display
"
: 
"
Mini-Mental State Examination [MMSE]
"

}

]
,

"
text
"
: 
"
Mini-Mental State Examination [MMSE]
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
effectiveDateTime
"
: 
"
2024-02-01
"
,

"
performer
"
: 
[

{

"
reference
"
: 
"
Practitioner/mental-health-provider-example-1
"
,

"
display
"
: 
"
Dr. Lazslo Cravensworth
"

}

]
,

"
component
"
: 
[

{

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
http://loinc.org
"
,

"
code
"
: 
"
72106-8
"
,

"
display
"
: 
"
Total score [MMSE]
"

}

]
,

"
text
"
: 
"
Total score [MMSE]
"

}
,

"
valueInteger
"
: 
30

}

]

}

<
Observation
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
cognitive-status-observation-example-3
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-screening-assessment|6.1.0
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
final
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
http://terminology.hl7.org/CodeSystem/observation-category
"
 />

<
code
value
=
"
survey
"
 />

<
display
value
=
"
Survey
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
Survey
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
cognitive-status
"
 />

<
display
value
=
"
Cognitive Status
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
Cognitive Status Category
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
http://loinc.org
"
 />

<
code
value
=
"
72107-6
"
 />

<
display
value
=
"
Mini-Mental State Examination [MMSE]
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
Mini-Mental State Examination [MMSE]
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
effectiveDateTime
value
=
"
2024-02-01
"
 />

<
performer
>

<
reference
value
=
"
Practitioner/mental-health-provider-example-1
"
 />

<
display
value
=
"
Dr. Lazslo Cravensworth
"
 />

</
performer
>

<
component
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
http://loinc.org
"
 />

<
code
value
=
"
72106-8
"
 />

<
display
value
=
"
Total score [MMSE]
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
Total score [MMSE]
"
 />

</
code
>

<
valueInteger
value
=
"
30
"
 />

</
component
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | cognitive-status-observation-example-3 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-screening-assessment|6.1.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | survey |
| Observation.category[0].coding[0].display[0] | Survey |
| Observation.category[0].text[0] | Survey |
| Observation.category[1].coding[0].system[0] | http://hl7.org/fhir/us/core/CodeSystem/us-core-category |
| Observation.category[1].coding[0].code[0] | cognitive-status |
| Observation.category[1].coding[0].display[0] | Cognitive Status |
| Observation.category[1].text[0] | Cognitive Status Category |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 72107-6 |
| Observation.code[0].coding[0].display[0] | Mini-Mental State Examination [MMSE] |
| Observation.code[0].text[0] | Mini-Mental State Examination [MMSE] |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Practitioner/mental-health-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Lazslo Cravensworth |
| Observation.component[0].code[0].coding[0].system[0] | http://loinc.org |
| Observation.component[0].code[0].coding[0].code[0] | 72106-8 |
| Observation.component[0].code[0].coding[0].display[0] | Total score [MMSE] |
| Observation.component[0].code[0].text[0] | Total score [MMSE] |
| Observation.component[0].value[0] | 30 |

