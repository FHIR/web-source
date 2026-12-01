# package:fhir.onc.bhp@0.2.0 | example-oxygen-saturation-example-1 - FHIR R4

## Example Observation: oxygen-saturation-example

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
oxygen-saturation-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-pulse-oximetry|6.1.0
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
2708-6
"
,

"
display
"
: 
"
Oxygen saturation in Arterial blood
"

}
,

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
59408-5
"
,

"
display
"
: 
"
Oxygen saturation in Arterial blood by Pulse oximetry
"

}

]
,

"
text
"
: 
"
oxygen_saturation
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
97
,

"
unit
"
: 
"
%O2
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
%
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
oxygen-saturation-example-1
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
http://hl7.org/fhir/us/core/StructureDefinition/us-core-pulse-oximetry|6.1.0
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
2708-6
"
 />

<
display
value
=
"
Oxygen saturation in Arterial blood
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
http://loinc.org
"
 />

<
code
value
=
"
59408-5
"
 />

<
display
value
=
"
Oxygen saturation in Arterial blood by Pulse oximetry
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
oxygen_saturation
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
97
"
 />

<
unit
value
=
"
%O2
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
%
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
| Observation.id[0] | oxygen-saturation-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-pulse-oximetry|6.1.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | vital-signs |
| Observation.category[0].coding[0].display[0] | Vital Signs |
| Observation.category[0].text[0] | Vital Signs |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 2708-6 |
| Observation.code[0].coding[0].display[0] | Oxygen saturation in Arterial blood |
| Observation.code[0].coding[1].system[0] | http://loinc.org |
| Observation.code[0].coding[1].code[0] | 59408-5 |
| Observation.code[0].coding[1].display[0] | Oxygen saturation in Arterial blood by Pulse oximetry |
| Observation.code[0].text[0] | oxygen_saturation |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Practitioner/pcp-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Doc Family |
| Observation.value[0].value[0] | 97 |
| Observation.value[0].unit[0] | %O2 |
| Observation.value[0].system[0] | http://unitsofmeasure.org |
| Observation.value[0].code[0] | % |

