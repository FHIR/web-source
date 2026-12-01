# package:fhir.onc.bhp@0.2.0 | example-no-morphine-preference-observation-example-1 - FHIR R4

## Example Observation: no-morphine-preference-observation-example

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.resourceType)
"
: 
"
Observation
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.id)
"
: 
"
no-morphine-preference-observation-example-1
"
,

"
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.meta)
"
: 
{

"
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.meta.profile)
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-treatment-intervention-preference
"

]

}
,

"
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.status)
"
: 
"
final
"
,

"
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category)
"
: 
[

{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.coding.system)
"
: 
"
http://hl7.org/fhir/us/core/CodeSystem/us-core-category
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.coding.code)
"
: 
"
treatment-intervention-preference
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.coding.display)
"
: 
"
Treatment Intervention Preference
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.text)
"
: 
"
Treatment Intervention Preference
"

}

]
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.coding.system)
"
: 
"
http://loinc.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.coding.code)
"
: 
"
75773-2
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.coding.display)
"
: 
"
Goals, preferences, and priorities for medical treatment Narrative - Reported
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.text)
"
: 
"
Goals, preferences, and priorities for medical treatment Narrative - Reported
"

}
,

"
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.subject)
"
: 
{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.subject.reference)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.subject.display)
"
: 
"
James Wolff
"

}
,

"
[effectiveDateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.effectiveDateTime)
"
: 
"
2024-02-01
"
,

"
[performer](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.performer)
"
: 
[

{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.performer.reference)
"
: 
"
Practitioner/pcp-provider-example-1
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.performer.display)
"
: 
"
Dr. Doc Family
"

}

]
,

"
[valueString](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.valueString)
"
: 
"
James made sure to let the staff know that he does NOT want morphine for his chest pain, citing a past struggle with opioids and other substances.
"

}

<
[Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.id)
value
=
"
no-morphine-preference-observation-example-1
"
 />

<
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.meta)
>

<
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.meta.profile)
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-treatment-intervention-preference
"
 />

</
meta
>

<
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.status)
value
=
"
final
"
 />

<
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.coding.system)
value
=
"
http://hl7.org/fhir/us/core/CodeSystem/us-core-category
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.coding.code)
value
=
"
treatment-intervention-preference
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.coding.display)
value
=
"
Treatment Intervention Preference
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.category.text)
value
=
"
Treatment Intervention Preference
"
 />

</
category
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.coding.system)
value
=
"
http://loinc.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.coding.code)
value
=
"
75773-2
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.coding.display)
value
=
"
Goals, preferences, and priorities for medical treatment Narrative - Reported
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.code.text)
value
=
"
Goals, preferences, and priorities for medical treatment Narrative - Reported
"
 />

</
code
>

<
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.subject)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.subject.reference)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.subject.display)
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
[effectiveDateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.effective)
value
=
"
2024-02-01
"
 />

<
[performer](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.performer)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.performer.reference)
value
=
"
Practitioner/pcp-provider-example-1
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.performer.display)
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
[valueString](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-treatment-intervention-preference.json&tab=details#Observation.value)
value
=
"
James made sure to let the staff know that he does NOT want morphine for his chest pain, citing a past struggle with opioids and other substances.
"
 />

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | no-morphine-preference-observation-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-treatment-intervention-preference |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://hl7.org/fhir/us/core/CodeSystem/us-core-category |
| Observation.category[0].coding[0].code[0] | treatment-intervention-preference |
| Observation.category[0].coding[0].display[0] | Treatment Intervention Preference |
| Observation.category[0].text[0] | Treatment Intervention Preference |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 75773-2 |
| Observation.code[0].coding[0].display[0] | Goals, preferences, and priorities for medical treatment Narrative - Reported |
| Observation.code[0].text[0] | Goals, preferences, and priorities for medical treatment Narrative - Reported |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0] | 2024-02-01 |
| Observation.performer[0].reference[0] | Practitioner/pcp-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Doc Family |
| Observation.value[0] | James made sure to let the staff know that he does NOT want morphine for his chest pain, citing a past struggle with opioids and other substances. |

