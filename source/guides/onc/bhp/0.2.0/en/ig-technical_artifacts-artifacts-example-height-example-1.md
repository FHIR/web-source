# package:fhir.onc.bhp@0.2.0 | example-height-example-1 - FHIR R4

## Example Observation: height-example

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
height-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-body-height|6.1.0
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
vital-signs
"
,

"
display
"
: 
"
Vital Signs
"

}

]
,

"
text
"
: 
"
Vital Signs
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
8302-2
"
,

"
display
"
: 
"
Body height
"

}

]
,

"
text
"
: 
"
height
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
Practitioner/pcp-provider-example-1
"
,

"
display
"
: 
"
Dr. Doc Family
"

}

]
,

"
valueQuantity
"
: 
{

"
value
"
: 
172.72
,

"
unit
"
: 
"
cm
"
,

"
system
"
: 
"
http://unitsofmeasure.org
"
,

"
code
"
: 
"
cm
"

}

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
height-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-body-height|6.1.0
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
vital-signs
"
 />

<
display
value
=
"
Vital Signs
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
Vital Signs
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
8302-2
"
 />

<
display
value
=
"
Body height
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
height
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
Practitioner/pcp-provider-example-1
"
 />

<
display
value
=
"
Dr. Doc Family
"
 />

</
performer
>

<
valueQuantity
>

<
value
value
=
"
172.72
"
 />

<
unit
value
=
"
cm
"
 />

<
system
value
=
"
http://unitsofmeasure.org
"
 />

<
code
value
=
"
cm
"
 />

</
valueQuantity
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | height-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-body-height|6.1.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | vital-signs |
| Observation.category[0].coding[0].display[0] | Vital Signs |
| Observation.category[0].text[0] | Vital Signs |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 8302-2 |
| Observation.code[0].coding[0].display[0] | Body height |
| Observation.code[0].text[0] | height |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Practitioner/pcp-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Doc Family |
| Observation.value[0].value[0] | 172.72 |
| Observation.value[0].unit[0] | cm |
| Observation.value[0].system[0] | http://unitsofmeasure.org |
| Observation.value[0].code[0] | cm |

