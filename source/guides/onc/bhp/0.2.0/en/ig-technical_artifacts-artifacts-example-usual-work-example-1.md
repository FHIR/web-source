# package:fhir.onc.bhp@0.2.0 | example-usual-work-example-1 - FHIR R4

## Example Observation: usual-work-example

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.resourceType)
"
: 
"
Observation
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.id)
"
: 
"
usual-work-example-1
"
,

"
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.meta)
"
: 
{

"
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.meta.profile)
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-occupation
"

]

}
,

"
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.status)
"
: 
"
final
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code.coding.system)
"
: 
"
http://loinc.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code.coding.code)
"
: 
"
11341-5
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code.coding.display)
"
: 
"
History of Occupation
"

}

]

}
,

"
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.subject)
"
: 
{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.subject.reference)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.subject.display)
"
: 
"
James Wolff
"

}
,

"
[performer](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.performer)
"
: 
[

{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.performer.reference)
"
: 
"
Practitioner/mental-health-provider-example-1
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.performer.display)
"
: 
"
Dr. Lazslo Cravensworth
"

}

]
,

"
[valueCodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.valueCodeableConcept)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.valueCodeableConcept.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.valueCodeableConcept.coding.system)
"
: 
"
urn:oid:2.16.840.1.114222.4.5.327
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.valueCodeableConcept.coding.code)
"
: 
"
45-2092.02.015820
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.valueCodeableConcept.coding.display)
"
: 
"
Farm Worker [Farmworkers and Laborers, Crop]
"

}

]

}

}

<
[Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.id)
value
=
"
usual-work-example-1
"
 />

<
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.meta)
>

<
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.meta.profile)
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-occupation
"
 />

</
meta
>

<
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.status)
value
=
"
final
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code.coding.system)
value
=
"
http://loinc.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code.coding.code)
value
=
"
11341-5
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.code.coding.display)
value
=
"
History of Occupation
"
 />

</
coding
>

</
code
>

<
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.subject)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.subject.reference)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.subject.display)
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
[performer](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.performer)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.performer.reference)
value
=
"
Practitioner/mental-health-provider-example-1
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.performer.display)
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
[valueCodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.value)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.value.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.value.coding.system)
value
=
"
urn:oid:2.16.840.1.114222.4.5.327
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.value.coding.code)
value
=
"
45-2092.02.015820
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-observation-occupation.json&tab=details#Observation.value.coding.display)
value
=
"
Farm Worker [Farmworkers and Laborers, Crop]
"
 />

</
coding
>

</
valueCodeableConcept
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | usual-work-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-observation-occupation |
| Observation.status[0] | final |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 11341-5 |
| Observation.code[0].coding[0].display[0] | History of Occupation |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.performer[0].reference[0] | Practitioner/mental-health-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Lazslo Cravensworth |
| Observation.value[0].coding[0].system[0] | urn:oid:2.16.840.1.114222.4.5.327 |
| Observation.value[0].coding[0].code[0] | 45-2092.02.015820 |
| Observation.value[0].coding[0].display[0] | Farm Worker [Farmworkers and Laborers, Crop] |

