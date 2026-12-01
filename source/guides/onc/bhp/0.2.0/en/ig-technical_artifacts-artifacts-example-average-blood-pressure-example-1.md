# package:fhir.onc.bhp@0.2.0 | example-average-blood-pressure-example-1 - FHIR R4

## Example Observation: average-blood-pressure-example

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.resourceType)
"
: 
"
Observation
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.id)
"
: 
"
average-blood-pressure-example-1
"
,

"
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.meta)
"
: 
{

"
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.meta.profile)
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-average-blood-pressure|7.0.0
"

]

}
,

"
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.status)
"
: 
"
final
"
,

"
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category)
"
: 
[

{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.coding.system)
"
: 
"
http://terminology.hl7.org/CodeSystem/observation-category
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.coding.code)
"
: 
"
vital-signs
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.coding.display)
"
: 
"
Vital Signs
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.text)
"
: 
"
Vital Signs
"

}

]
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.coding.system)
"
: 
"
http://loinc.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.coding.code)
"
: 
"
96607-7
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.coding.display)
"
: 
"
Blood pressure panel mean systolic and mean diastolic
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.text)
"
: 
"
Avg Blood pressure systolic and diastolic
"

}
,

"
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.subject)
"
: 
{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.subject.reference)
"
: 
"
Patient/bh-patient-example
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.subject.display)
"
: 
"
James Wolff
"

}
,

"
[effectivePeriod](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.effectivePeriod)
"
: 
{

"
[start](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.effectivePeriod.start)
"
: 
"
2024-02-01T01:06:52.48Z
"
,

"
[end](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.effectivePeriod.end)
"
: 
"
2024-02-01T13:07:01.166Z
"

}
,

"
[performer](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.performer)
"
: 
[

{

"
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.performer.reference)
"
: 
"
Practitioner/pcp-provider-example-1
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.performer.display)
"
: 
"
Dr. Doc Family
"

}

]
,

"
[component](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component)
"
: 
[

{

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.system)
"
: 
"
http://loinc.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.code)
"
: 
"
96608-5
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.display)
"
: 
"
Systolic blood pressure mean
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.text)
"
: 
"
Average systolic blood pressure
"

}
,

"
[valueQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity)
"
: 
{

"
[value](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity.value)
"
: 
157
,

"
[unit](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity.unit)
"
: 
"
mm[Hg]
"
,

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity.system)
"
: 
"
http://unitsofmeasure.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity.code)
"
: 
"
mm[Hg]
"

}

}
,

{

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code)
"
: 
{

"
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding)
"
: 
[

{

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.system)
"
: 
"
http://loinc.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.code)
"
: 
"
96609-3
"
,

"
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.display)
"
: 
"
Diastolic blood pressure mean
"

}

]
,

"
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.text)
"
: 
"
Average diastolic blood pressure
"

}
,

"
[valueQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity)
"
: 
{

"
[value](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity.value)
"
: 
92
,

"
[unit](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity.unit)
"
: 
"
mm[Hg]
"
,

"
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity.system)
"
: 
"
http://unitsofmeasure.org
"
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.valueQuantity.code)
"
: 
"
mm[Hg]
"

}

}

]

}

<
[Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.id)
value
=
"
average-blood-pressure-example-1
"
 />

<
[meta](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.meta)
>

<
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.meta.profile)
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-average-blood-pressure|7.0.0
"
 />

</
meta
>

<
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.status)
value
=
"
final
"
 />

<
[category](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.coding.system)
value
=
"
http://terminology.hl7.org/CodeSystem/observation-category
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.coding.code)
value
=
"
vital-signs
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.coding.display)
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
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.category.text)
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
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.coding.system)
value
=
"
http://loinc.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.coding.code)
value
=
"
96607-7
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.coding.display)
value
=
"
Blood pressure panel mean systolic and mean diastolic
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.code.text)
value
=
"
Avg Blood pressure systolic and diastolic
"
 />

</
code
>

<
[subject](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.subject)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.subject.reference)
value
=
"
Patient/bh-patient-example
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.subject.display)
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
[effectivePeriod](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.effective)
>

<
[start](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.effective.start)
value
=
"
2024-02-01T01:06:52.48Z
"
 />

<
[end](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.effective.end)
value
=
"
2024-02-01T13:07:01.166Z
"
 />

</
effectivePeriod
>

<
[performer](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.performer)
>

<
[reference](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.performer.reference)
value
=
"
Practitioner/pcp-provider-example-1
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.performer.display)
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
[component](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component)
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.system)
value
=
"
http://loinc.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.code)
value
=
"
96608-5
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.display)
value
=
"
Systolic blood pressure mean
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.text)
value
=
"
Average systolic blood pressure
"
 />

</
code
>

<
[valueQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value)
>

<
[value](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value.value)
value
=
"
157
"
 />

<
[unit](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value.unit)
value
=
"
mm[Hg]
"
 />

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value.system)
value
=
"
http://unitsofmeasure.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value.code)
value
=
"
mm[Hg]
"
 />

</
valueQuantity
>

</
component
>

<
[component](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component)
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code)
>

<
[coding](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding)
>

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.system)
value
=
"
http://loinc.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.code)
value
=
"
96609-3
"
 />

<
[display](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.coding.display)
value
=
"
Diastolic blood pressure mean
"
 />

</
coding
>

<
[text](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.code.text)
value
=
"
Average diastolic blood pressure
"
 />

</
code
>

<
[valueQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value)
>

<
[value](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value.value)
value
=
"
92
"
 />

<
[unit](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value.unit)
value
=
"
mm[Hg]
"
 />

<
[system](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value.system)
value
=
"
http://unitsofmeasure.org
"
 />

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-average-blood-pressure.json&tab=details#Observation.component.value.code)
value
=
"
mm[Hg]
"
 />

</
valueQuantity
>

</
component
>

</
Observation
>


| | |
| :--- | :--- |
| Observation.id[0] | average-blood-pressure-example-1 |
| Observation.meta[0].profile[0] | http://hl7.org/fhir/us/core/StructureDefinition/us-core-average-blood-pressure|7.0.0 |
| Observation.status[0] | final |
| Observation.category[0].coding[0].system[0] | http://terminology.hl7.org/CodeSystem/observation-category |
| Observation.category[0].coding[0].code[0] | vital-signs |
| Observation.category[0].coding[0].display[0] | Vital Signs |
| Observation.category[0].text[0] | Vital Signs |
| Observation.code[0].coding[0].system[0] | http://loinc.org |
| Observation.code[0].coding[0].code[0] | 96607-7 |
| Observation.code[0].coding[0].display[0] | Blood pressure panel mean systolic and mean diastolic |
| Observation.code[0].text[0] | Avg Blood pressure systolic and diastolic |
| Observation.subject[0].reference[0] | Patient/bh-patient-example |
| Observation.subject[0].display[0] | James Wolff |
| Observation.effective[0].start[0] | 2024-02-01T01:06:52.48Z |
| Observation.effective[0].end[0] | 2024-02-01T13:07:01.166Z |
| Observation.performer[0].reference[0] | Practitioner/pcp-provider-example-1 |
| Observation.performer[0].display[0] | Dr. Doc Family |
| Observation.component[0].code[0].coding[0].system[0] | http://loinc.org |
| Observation.component[0].code[0].coding[0].code[0] | 96608-5 |
| Observation.component[0].code[0].coding[0].display[0] | Systolic blood pressure mean |
| Observation.component[0].code[0].text[0] | Average systolic blood pressure |
| Observation.component[0].value[0].value[0] | 157 |
| Observation.component[0].value[0].unit[0] | mm[Hg] |
| Observation.component[0].value[0].system[0] | http://unitsofmeasure.org |
| Observation.component[0].value[0].code[0] | mm[Hg] |
| Observation.component[1].code[0].coding[0].system[0] | http://loinc.org |
| Observation.component[1].code[0].coding[0].code[0] | 96609-3 |
| Observation.component[1].code[0].coding[0].display[0] | Diastolic blood pressure mean |
| Observation.component[1].code[0].text[0] | Average diastolic blood pressure |
| Observation.component[1].value[0].value[0] | 92 |
| Observation.component[1].value[0].unit[0] | mm[Hg] |
| Observation.component[1].value[0].system[0] | http://unitsofmeasure.org |
| Observation.component[1].value[0].code[0] | mm[Hg] |

