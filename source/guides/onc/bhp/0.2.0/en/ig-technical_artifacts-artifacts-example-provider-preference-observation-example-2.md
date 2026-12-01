# package:fhir.onc.bhp@0.2.0 | example-provider-preference-observation-example-2 - FHIR R4

## Example Observation: provider-preference-observation-example

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.resourceType)
"
: 
"
Observation
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.id)
"
: 
"
provider-preference-observation-example-2
"
,

"
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.meta)
"
: 
{

"
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.meta.profile)
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-care-experience-preference
"

]

}
,

"
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.status)
"
: 
"
final
"
,

"
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category)
"
: 
[

{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.coding.system)
"
: 
"
http://hl7.org/fhir/us/core/CodeSystem/us-core-category
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.coding.code)
"
: 
"
care-experience-preference
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.coding.display)
"
: 
"
Care experience preference
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.text)
"
: 
"
Care Experience Preference
"

}

]
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.coding.system)
"
: 
"
http://loinc.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.coding.code)
"
: 
"
95541-9
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.coding.display)
"
: 
"
Care experience preference
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.text)
"
: 
"
Care Experience Preference
"

}
,

"
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.subject)
"
: 
{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.subject.reference)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.subject.display)
"
: 
"
James Wolff
"

}
,

"
[effectiveDateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.effectiveDateTime)
"
: 
"
2024-02-01
"
,

"
[performer](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.performer)
"
: 
[

{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.performer.reference)
"
: 
"
Practitioner/pcp-provider-example-1
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.performer.display)
"
: 
"
Dr. Doc Family
"

}

]
,

"
[valueCodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.valueCodeableConcept)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.valueCodeableConcept.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.valueCodeableConcept.coding.system)
"
: 
"
http://snomed.info/sct
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.valueCodeableConcept.coding.code)
"
: 
"
314433002
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.valueCodeableConcept.coding.display)
"
: 
"
Preference for health professional (finding)
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.valueCodeableConcept.text)
"
: 
"
Preference for health professional
"

}

}

<
[Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.id)
value
=
"
provider-preference-observation-example-2
"
 />

<
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.meta)
>

<
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.meta.profile)
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-care-experience-preference
"
 />

</
meta
>

<
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.status)
value
=
"
final
"
 />

<
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.coding.system)
value
=
"
http://hl7.org/fhir/us/core/CodeSystem/us-core-category
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.coding.code)
value
=
"
care-experience-preference
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.coding.display)
value
=
"
Care experience preference
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.category.text)
value
=
"
Care Experience Preference
"
 />

</
category
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.coding.system)
value
=
"
http://loinc.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.coding.code)
value
=
"
95541-9
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.coding.display)
value
=
"
Care experience preference
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.code.text)
value
=
"
Care Experience Preference
"
 />

</
code
>

<
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.subject)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.subject.reference)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.subject.display)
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
[effectiveDateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.effective)
value
=
"
2024-02-01
"
 />

<
[performer](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.performer)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.performer.reference)
value
=
"
Practitioner/pcp-provider-example-1
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.performer.display)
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
[valueCodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.value)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.value.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.value.coding.system)
value
=
"
http://snomed.info/sct
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.value.coding.code)
value
=
"
314433002
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.value.coding.display)
value
=
"
Preference for health professional (finding)
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-care-experience-preference.json&tab=details#Observation.value.text)
value
=
"
Preference for health professional
"
 />

</
valueCodeableConcept
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | provider-preference-observation-example-2 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-care-experience-preference |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://hl7.org/fhir/us/core/CodeSystem/us-core-category |
| Observation.category[0].coding[0].code[0] | care-experience-preference |
| Observation.category[0].coding[0].display[0] | Care experience preference |
| Observation.category[0].text[0] | Care Experience Preference |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 95541-9 |
| Observation.code[0].coding[0].display[0] | Care experience preference |
| Observation.code[0].text[0] | Care Experience Preference |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Practitioner/pcp-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Doc Family |
| Observation.value[0].coding[0].system[0] | http://snomed.info/sct |
| Observation.value[0].coding[0].code[0] | 314433002 |
| Observation.value[0].coding[0].display[0] | Preference for health professional (finding) |
| Observation.value[0].text[0] | Preference for health professional |

