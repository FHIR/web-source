# package:fhir.onc.bhp@0.2.0 | structuredefinition-bh-grant-info - FHIR R4

## Grant Information Observation Profile

| | |
| :--- | :--- |
| *Official URL:*`http://fhir.org/guides/onc/bhp/StructureDefinition/bh-grant-info` | *Version:*0.2.0 |
| *Parent:* | *Computable Name:* |

### Formal Views of Profile Content

diff
hybrid
snap

show common

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): id
  * C: Σ
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-id.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.id```**Short description**Logical id of this artifact**Definition**The logical id of the resource, as used in the URL for the resource. Once assigned, this value never changes.**Comments**The only time that a resource does not have an id is when it is being submitted to the server using a create operation.**Data type**[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-id.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): meta
  * C: Σ
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Meta](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Meta.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.meta```**Short description**Metadata about the resource**Definition**The metadata about the resource. This is content that is maintained by the infrastructure. Changes to the content might not always be associated with version changes to the resource.**Data type**[Meta](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Meta.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): implicitRules
  * C: Σ?!
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.implicitRules```**Short description**A set of rules under which this content was created**Definition**A reference to a set of rules that were followed when the resource was constructed, and which must be understood when processing the content. Often, this is a reference to an implementation guide that defines the special rules along with other profiles etc.**Comments**Asserting this rule set restricts the content to be only understood by a limited set of trading partners. This inherently limits the usefulness of the data in the long term. However, the existing health eco-system is highly fractured, and not yet ready to define, collect, and exchange data in a generally computable sense. Wherever possible, implementers and/or specification writers should avoid using this element. Often, when used, the URL is a reference to an implementation guide that defines these special rules as part of it's narrative along with other profiles, value sets, etc.**Data type**[uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): language
  * C: 
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.language```**Short description**Language of the resource content**Definition**The base language in which the resource is written.**Comments**Language is provided to support indexing and accessibility (typically, services such as text to speech use the language tag). The html language tag in the narrative applies to the narrative. The language tag on the resource may be used to specify the language of other presentations generated from the data in the resource. Not all the content has to be in the base language. The Resource.language should not be assumed to apply to the narrative automatically. If a language is specified, it should it also be specified on the div element in the html (see rules in HTML5 for information about the relationship between xml:lang and the html lang attribute).**Data type**[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)**Binding**A human language.[CommonLanguages](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-languages.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Binding extensions**

**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): text
  * C: 
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Narrative](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Narrative.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.text```**Short description**Text summary of the resource, for human interpretation**Alternate names**narrative, html, xhtml, display**Definition**A human-readable narrative that contains a summary of the resource and can be used to represent the content of the resource to a human. The narrative need not encode all the structured data, but is required to contain sufficient detail to make it "clinically safe" for a human to just read the narrative. Resource definitions may define what content should be represented in the narrative to ensure clinical safety.**Comments**Contained resources do not have narrative. Resources that are not contained SHOULD have a narrative. In some cases, a resource may only have text with little or no additional discrete data (as long as all minOccurs=1 elements are satisfied). This may be necessary for data from legacy systems where information is captured as a "text blob" or where text is additionally entered raw or narrated and encoded information is added later.**Data type**[Narrative](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Narrative.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A
* **rim: **Act.text?

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): contained
  * C: 
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.contained```**Short description**Contained, inline Resources**Alternate names**inline resources, anonymous resources, contained resources**Definition**These resources do not have an independent existence apart from the resource that contains them - they cannot be identified independently, and nor can they have their own independent transaction scope.**Comments**This should never be done when the content can be identified properly, as once identification is lost, it is extremely difficult (and context dependent) to restore it again. Contained resources may have profiles and tags In their meta elements, but SHALL NOT have security labels.**Data type**[Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json)**Mappings*** **rim: **Entity. Role, or Act
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): extension
  * C: C
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: **Element id**```Observation.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the resource. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): program-info
  * C: C
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)(Complex)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: **Element id**```Observation.extension:program-info```**Short description**Program information including program ID and grant number**Alternate names**extensions, user content**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)(Complex)**Extension URL**[GrantProgramIdAndNumber](ig-technical_artifacts-artifacts-structuredefinition-program-info.md)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): modifierExtension
  * C: ?!C
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.modifierExtension```**Short description**Extensions that cannot be ignored**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the resource and that modifies the understanding of the element that contains it and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer is allowed to define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself).**Requirements**Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension).**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): identifier
  * C: Σ
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.identifier```**Short description**Business Identifier for observation**Definition**A unique identifier assigned to this observation.**Requirements**Allows observations to be distinguished and referenced.**Data type**[Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CX / EI (occasionally, more often EI maps to a resource id or a URL)
* **rim: **II - The Identifier class is a little looser than the v3 type II because it allows URIs as well as registered OIDs or GUIDs. Also maps to Role[classCode=IDENT]
* **servd: **Identifier
* **workflow: **Event.identifier
* **w5: **FiveWs.identifier
* **v2: **OBX.21 For OBX segments from systems without OBX-21 support a combination of ORC/OBR and OBX must be negotiated between trading partners to uniquely identify the OBX segment. Depending on how V2 has been implemented each of these may be an option: 1) OBR-3 + OBX-3 + OBX-4 or 2) OBR-3 + OBR-4 + OBX-3 + OBX-4 or 2) some other way to uniquely ID the OBR/ORC + OBX-3 + OBX-4.
* **rim: **id

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): basedOn
  * C: ΣC
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([CarePlan](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CarePlan.json) | [DeviceRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DeviceRequest.json) | [ImmunizationRecommendation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImmunizationRecommendation.json) | [MedicationRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationRequest.json) | [NutritionOrder](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-NutritionOrder.json) | [ServiceRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ServiceRequest.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.basedOn```**Short description**Fulfills plan, proposal or order**Alternate names**Fulfills**Definition**A plan, proposal or order that is fulfilled in whole or in part by this event. For example, a MedicationRequest may require a patient to have laboratory test performed before it is dispensed.**Requirements**Allows tracing of authorization for the event and tracking whether proposals/recommendations were acted upon.**Comments**References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([CarePlan](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CarePlan.json) | [DeviceRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DeviceRequest.json) | [ImmunizationRecommendation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImmunizationRecommendation.json) | [MedicationRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationRequest.json) | [NutritionOrder](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-NutritionOrder.json) | [ServiceRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ServiceRequest.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.basedOn
* **v2: **ORC
* **rim: **.inboundRelationship[typeCode=COMP].source[moodCode=EVN]

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): partOf
  * C: ΣC
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([ImagingStudy](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImagingStudy.json) | [Immunization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Immunization.json) | [MedicationAdministration](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationAdministration.json) | [MedicationDispense](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationDispense.json) | [MedicationStatement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationStatement.json) | [Procedure](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Procedure.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.partOf```**Short description**Part of referenced event**Alternate names**Container**Definition**A larger event of which this particular Observation is a component or step. For example, an observation as part of a procedure.**Comments**To link an Observation to an Encounter use `encounter`. See the [Notes](http://hl7.org/fhir/R4/observation.html#obsgrouping) below for guidance on referencing another Observation.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([ImagingStudy](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImagingStudy.json) | [Immunization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Immunization.json) | [MedicationAdministration](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationAdministration.json) | [MedicationDispense](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationDispense.json) | [MedicationStatement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationStatement.json) | [Procedure](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Procedure.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.partOf
* **v2: **Varies by domain
* **rim: **.outboundRelationship[typeCode=FLFS].target

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): status
  * C: SΣ?!
  * : 1..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.status```**Short description**registered | preliminary | final | amended +**Definition**The status of the result value.**Requirements**Need to track the status of individual results. Some results are finalized before the whole report is finalized.**Comments**This element is labeled as a modifier because the status contains codes that mark the resource as not currently valid.**Data type**[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)**Binding**Codes providing the status of an observation.[ObservationStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-observation-status.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **workflow: **Event.status
* **w5: **FiveWs.status
* **sct-concept: **< 445584004 |Report by finality status|
* **v2: **OBX-11
* **rim: **status Amended & Final are differentiated by whether it is the subject of a ControlAct event with a type of "revise"

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): category
  * C: S
  * : 1..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.category```**Short description**Classification of type of observation**Definition**A code that classifies the general type of observation being made.**Requirements**Used for filtering what observations are retrieved and displayed.**Comments**In addition to the required category valueset, this element allows various categorization schemes based on the owner’s definition of the category and effectively multiple categories can be used at once. The level of granularity is defined by the category concepts in the value set.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Slicing**Unordered, Open, by $this(Pattern)**Binding**Codes for high level observation categories.[ObservationCategoryCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-category.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): us-core
  * C: S
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.category:us-core```**Short description**Classification of type of observation**Definition**A code that classifies the general type of observation being made.**Requirements**Used for filtering what observations are retrieved and displayed.**Comments**In addition to the required category valueset, this element allows various categorization schemes based on the owner’s definition of the category and effectively multiple categories can be used at once. The level of granularity is defined by the category concepts in the value set.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Note that other codes are permitted, see [Required Bindings When Slicing by Value Sets](general-requirements.html#required-bindings-when-slicing-by-valuesets)[USCoreSimpleObservationCategory](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/ValueSet-us-core-simple-observation-category.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): bh_funding
  * C: S
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: **Element id**```Observation.category:bh_funding```**Short description**Classification of type of observation**Definition**A code that classifies the general type of observation being made.**Requirements**Used for filtering what observations are retrieved and displayed.**Comments**In addition to the required category valueset, this element allows various categorization schemes based on the owner’s definition of the category and effectively multiple categories can be used at once. The level of granularity is defined by the category concepts in the value set.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes for high level observation categories.[BehavioralHealthProgramFundingTypes](ig-technical_artifacts-artifacts-valueset-bh-funding-types.md) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): code
  * C: SΣ
  * : 1..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.code```**Short description**Type of observation (code / type)**Alternate names**Name**Definition**Describes what was observed. Sometimes this is called the observation "name".**Requirements**Knowing what kind of observation is being made is essential to understanding the observation.**Comments****All** code-value and, if present, component.code-component.value pairs need to be taken into account to correctly understand the meaning of the observation.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes identifying names of simple observations.[LOINCCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-codes.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **workflow: **Event.code
* **w5: **FiveWs.what[x]
* **sct-concept: **< 363787002 |Observable entity| OR < 386053000 |Evaluation procedure|
* **v2: **OBX-3
* **rim: **code
* **sct-attr: **116680003 |Is a|

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): subject
  * C: SΣC
  * : 1..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [Group](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Group.json) | [USCoreLocationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-location.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) S )
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.subject```**Short description**Who and/or what the observation is about**Definition**The patient, or group of patients, location, or device this observation is about and into whose record the observation is placed. If the actual focus of the observation is different from the subject (or a sample of, part, or region of the subject), the `focus` element or the `code` itself specifies the actual focus of the observation.**Requirements**Observations have no value if you don't know who or what they're about.**Comments**One would expect this element to be a cardinality of 1..1. The only circumstance in which the subject can be missing is when the observation is made by a device that does not know the patient. In this case, the observation SHALL be matched to a patient through some context/channel matching technique, and at this point, the observation should be updated.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [Group](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Group.json) | [USCoreLocationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-location.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) S )**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.subject
* **w5: **FiveWs.subject[x]
* **v2: **PID-3
* **rim: **participation[typeCode=RTGT] 
* **w5: **FiveWs.subject

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): focus
  * C: ΣC
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.focus```**Short description**What the observation is about, when it is not about the subject of record**Definition**The actual focus of an observation when it is not the patient of record representing something or someone associated with the patient such as a spouse, parent, fetus, or donor. For example, fetus observations in a mother's record. The focus of an observation could also be an existing condition, an intervention, the subject's diet, another observation of the subject, or a body structure such as tumor or implanted device. An example use case would be using the Observation resource to capture whether the mother is trained to change her child's tracheostomy tube. In this example, the child is the patient of record and the mother is the focus.**Comments**Typically, an observation is made about the subject - a patient, or group of patients, location, or device - and the distinction between the subject and what is directly measured for an observation is specified in the observation code itself ( e.g., "Blood Glucose") and does not need to be represented separately using this element. Use `specimen` if a reference to a specimen is required. If a code is required instead of a resource use either `bodysite` for bodysites or the standard extension [focusCode](http://hl7.org/fhir/R4/extension-observation-focuscode.html).**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **w5: **FiveWs.subject[x]
* **v2: **OBX-3
* **rim: **participation[typeCode=SBJ]
* **w5: **FiveWs.subject

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): encounter
  * C: ΣC
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Encounter](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Encounter.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.encounter```**Short description**Healthcare event during which this observation is made**Alternate names**Context**Definition**The healthcare event (e.g. a patient and healthcare provider interaction) during which this observation is made.**Requirements**For some observations it may be important to know the link between an observation and a particular encounter.**Comments**This will typically be the encounter the event occurred within, but some events may be initiated prior to or after the official completion of an encounter but still be tied to the context of the encounter (e.g. pre-admission laboratory tests).**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Encounter](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Encounter.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.context
* **w5: **FiveWs.context
* **v2: **PV1
* **rim: **inboundRelationship[typeCode=COMP].source[classCode=ENC, moodCode=EVN]

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): effective[x]
  * C: SΣ
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): 
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.effective[x]```**Short description**Clinically relevant time/time-period for observation**Alternate names**Occurrence**Definition**The time or time-period the observed value is asserted as being true. For biological subjects - e.g., human patients - this is usually called the "physiologically relevant time".**Requirements**Knowing when an observation was deemed true is important to its relevance as well as determining trends.**Comments**At least a date should be present unless this observation is a historical report.**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **workflow: **Event.occurrence[x]
* **w5: **FiveWs.done[x]
* **v2: **OBX-14, and/or OBX-19 after v2.4 (depends on who observation made)
* **rim: **effectiveTime

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): effectiveDateTime
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json) S 
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json) S 
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): effectiveInstant
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): effectivePeriod
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): effectiveTiming
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Timing](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Timing.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[Timing](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Timing.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): issued
  * C: Σ
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.issued```**Short description**Date/Time this version was made available**Definition**The date and time this version of the observation was made available to providers, typically after the results have been reviewed and verified.**Comments**For Observations that don’t require review and verification, it may be the same as the [`lastUpdated` ](http://hl7.org/fhir/R4/resource-definitions.html#Meta.lastUpdated) time of the resource itself. For Observations that do require review and verification for certain updates, it might not be the same as the `lastUpdated` time of the resource itself due to a non-clinically significant update that doesn’t require the new version to be reviewed and verified again.**Data type**[instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **w5: **FiveWs.recorded
* **v2: **OBR.22 (or MSH.7), or perhaps OBX-19 (depends on who observation made)
* **rim: **participation[typeCode=AUT].time

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): performer
  * C: SΣC
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([USCoreOrganizationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-organization.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: **Element id**```Observation.performer```**Short description**Who is responsible for the observation**Definition**Who was responsible for asserting the observed value as "true".**Requirements**May give a degree of confidence in the observation and also indicates where follow-up questions should be directed.**Comments**References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([USCoreOrganizationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-organization.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.performer.actor
* **w5: **FiveWs.actor
* **v2: **OBX.15 / (Practitioner) OBX-16, PRT-5:PRT-4='RO' / (Device) OBX-18 , PRT-10:PRT-4='EQUIP' / (Organization) OBX-23, PRT-8:PRT-4='PO'
* **rim: **participation[typeCode=PRF]

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): value[x]
  * C: SΣC
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: **Element id**```Observation.value[x]```**Short description**Actual result**Definition**The information determined as a result of making the observation, if the information has a simple value.**Requirements**An observation exists to have a value, though it might not if it is in error, or if it represents a group of observations.**Comments**An observation may have; 1) a single value here, 2) both a value and a set of related or component values, or 3) only a set of related or component values. If a value is present, the datatype for this element should be determined by Observation.code. A CodeableConcept with just a text would be used instead of a string if the field was usually coded, or if the type associated with the Observation.code defines a coded value. For additional guidance, see the [Notes section](http://hl7.org/fhir/R4/observation.html#notes) below.**Binding**[BehavioralHealthProgramFundingTypes](ig-technical_artifacts-artifacts-valueset-bh-funding-types.md) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-7****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **sct-concept: **< 441742003 |Evaluation finding|
* **v2: **OBX.2, OBX.5, OBX.6
* **rim: **value
* **sct-attr: **363714003 |Interprets|

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueCodeableConcept
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) S 
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: **Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) S 
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): dataAbsentReason
  * C: C
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.dataAbsentReason```**Short description**Why the result is missing**Definition**Provides a reason why the expected value in the element Observation.value[x] is missing.**Requirements**For many results it is necessary to handle exceptional values in measurements.**Comments**Null or exceptional values can be represented two ways in FHIR Observations. One way is to simply include them in the value set and represent the exceptions in the value. For example, measurement values for a serology test could be "detected", "not detected", "inconclusive", or "specimen unsatisfactory".The alternate way is to use the value element for actual observations and use the explicit dataAbsentReason element to record exceptional values. For example, the dataAbsentReason code "error" could be used when the measurement was not completed. Note that an observation may only be reported if there are values to report. For example differential cell counts values may be reported only when > 0. Because of these options, use-case agreements are required to interpret general observations for null or exceptional values.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes specifying why the result (`Observation.value[x]`) is missing.[DataAbsentReason](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-data-absent-reason.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-6****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **v2: **N/A
* **rim: **value.nullFlavor

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): interpretation
  * C: 
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.interpretation```**Short description**High, low, normal, etc.**Alternate names**Abnormal Flag**Definition**A categorical assessment of an observation value. For example, high, low, normal.**Requirements**For some results, particularly numeric results, an interpretation is necessary to fully understand the significance of a result.**Comments**Historically used for laboratory results (known as 'abnormal flag' ), its use extends to other use cases where coded interpretations are relevant. Often reported as one or more simple compact codes this element is often placed adjacent to the result value in reports and flow sheets to signal the meaning/normalcy status of the result.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes identifying interpretations of observations.[ObservationInterpretationCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-interpretation.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 260245000 |Findings values|
* **v2: **OBX-8
* **rim: **interpretationCode
* **sct-attr: **363713009 |Has interpretation|

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): note
  * C: 
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Annotation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Annotation.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.note```**Short description**Comments about the observation**Definition**Comments about the observation or the results.**Requirements**Need to be able to provide free text additional information.**Comments**May include general statements about the observation, or statements about significant, unexpected or unreliable results values, or information about its source when relevant to its interpretation.**Data type**[Annotation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Annotation.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **N/A
* **rim: **Act
* **v2: **NTE.3 (partner NTE to OBX, or sometimes another (child?) OBX)
* **rim: **subjectOf.observationEvent[code="annotation"].value

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): bodySite
  * C: 
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.bodySite```**Short description**Observed body part**Definition**Indicates the site on the subject's body where the observation was made (i.e. the target site).**Comments**Only used if not implicit in code found in Observation.code. In many systems, this may be represented as a related observation instead of an inline component.If the use case requires BodySite to be handled as a separate resource (e.g. to identify and track separately) then use the standard extension[ bodySite](http://hl7.org/fhir/R4/extension-bodysite.html).**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes describing anatomical locations. May include laterality.[SNOMEDCTBodyStructures](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-body-site.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 123037004 |Body structure|
* **v2: **OBX-20
* **rim: **targetSiteCode
* **sct-attr: **718497002 |Inherent location|

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): method
  * C: 
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.method```**Short description**How it was done**Definition**Indicates the mechanism used to perform the observation.**Requirements**In some cases, method can impact results and is thus used for determining whether results can be compared or determining significance of results.**Comments**Only used if not implicit in code for Observation.code.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Methods for simple observations.[ObservationMethods](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-methods.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **v2: **OBX-17
* **rim: **methodCode

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): specimen
  * C: C
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Specimen](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Specimen.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.specimen```**Short description**Specimen used for this observation**Definition**The specimen that was used when this observation was made.**Comments**Should only be used if not implicit in code found in `Observation.code`. Observations are not made on specimens themselves; they are made on a subject, but in many cases by the means of a specimen. Note that although specimens are often involved, they are not always tracked and reported explicitly. Also note that observation resources may be used in contexts that track the specimen explicitly (e.g. Diagnostic Report).**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Specimen](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Specimen.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **sct-concept: **< 123038009 |Specimen|
* **v2: **SPM segment
* **rim: **participation[typeCode=SPC].specimen
* **sct-attr: **704319004 |Inherent in|

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): device
  * C: C
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [DeviceMetric](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DeviceMetric.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.device```**Short description**(Measurement) Device**Definition**The device used to generate the observation data.**Comments**Note that this is not meant to represent a device involved in the transmission of the result, e.g., a gateway. Such devices may be documented using the Provenance resource where relevant.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [DeviceMetric](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DeviceMetric.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **sct-concept: **< 49062001 |Device|
* **v2: **OBX-17 / PRT -10
* **rim: **participation[typeCode=DEV]
* **sct-attr: **424226004 |Using device|

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): referenceRange
  * C: C
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange```**Short description**Provides guide for interpretation**Definition**Guidance on how to interpret the value by comparison to a normal or recommended range. Multiple reference ranges are interpreted as an "OR". In other words, to represent two distinct target populations, two `referenceRange` elements would be used.**Requirements**Knowing what values are considered "normal" can help evaluate the significance of a particular result. Need to be able to provide multiple reference ranges for different contexts.**Comments**Most observations only have one generic reference range. Systems MAY choose to restrict to only supplying the relevant reference range based on knowledge about the patient (e.g., specific to the patient's age, gender, weight and other factors), but this might not be possible or appropriate. Whenever more than one reference range is supplied, the differences between them SHOULD be provided in the reference range and/or age properties.**Data type**[BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **obs-3: **Must have at least a low or a high or text
`low.exists() or high.exists() or text.exists()`
**Mappings*** **rim: **n/a
* **v2: **OBX.7
* **rim: **outboundRelationship[typeCode=REFV]/target[classCode=OBS, moodCode=EVN]

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): id
  * C: 
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): extension
  * C: C
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): modifierExtension
  * C: Σ?!C
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.modifierExtension```**Short description**Extensions that cannot be ignored even if unrecognized**Alternate names**extensions, user content, modifiers**Definition**May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself).**Requirements**Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension).**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): low
  * C: C
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [SimpleQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SimpleQuantity.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.low```**Short description**Low Range, if relevant**Definition**The value of the low bound of the reference range. The low bound of the reference range endpoint is inclusive of the value (e.g. reference range is >=5 - <=9). If the low bound is omitted, it is assumed to be meaningless (e.g. reference range is <=2.3).**Comments**The context of use may frequently define what kind of quantity this is and therefore what kind of units can be used. The context of use may also restrict the values for the comparator.**Data type**[SimpleQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SimpleQuantity.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-3****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **qty-3: **If a code for the unit is present, the system SHALL also be present
`code.empty() or system.exists()`
* **sqty-1: **The comparator is not used on a SimpleQuantity
`comparator.empty()`
**Mappings*** **rim: **n/a
* **v2: **SN (see also Range) or CQ
* **rim: **PQ, IVL<PQ>, MO, CO, depending on the values
* **v2: **OBX-7
* **rim: **value:IVL_PQ.low

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): high
  * C: C
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [SimpleQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SimpleQuantity.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.high```**Short description**High Range, if relevant**Definition**The value of the high bound of the reference range. The high bound of the reference range endpoint is inclusive of the value (e.g. reference range is >=5 - <=9). If the high bound is omitted, it is assumed to be meaningless (e.g. reference range is >= 2.3).**Comments**The context of use may frequently define what kind of quantity this is and therefore what kind of units can be used. The context of use may also restrict the values for the comparator.**Data type**[SimpleQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SimpleQuantity.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-3****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **qty-3: **If a code for the unit is present, the system SHALL also be present
`code.empty() or system.exists()`
* **sqty-1: **The comparator is not used on a SimpleQuantity
`comparator.empty()`
**Mappings*** **rim: **n/a
* **v2: **SN (see also Range) or CQ
* **rim: **PQ, IVL<PQ>, MO, CO, depending on the values
* **v2: **OBX-7
* **rim: **value:IVL_PQ.high

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): type
  * C: 
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.type```**Short description**Reference range qualifier**Definition**Codes to indicate the what part of the targeted reference population it applies to. For example, the normal or therapeutic range.**Requirements**Need to be able to say what kind of reference range this is - normal, recommended, therapeutic, etc., - for proper interpretation.**Comments**This SHOULD be populated if there is more than one range. If this element is not present then the normal range is assumed.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Code for the meaning of a reference range.[ObservationReferenceRangeMeaningCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-referencerange-meaning.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 260245000 |Findings values| OR < 365860008 |General clinical state finding| OR < 250171008 |Clinical history or observation findings| OR < 415229000 |Racial group| OR < 365400002 |Finding of puberty stage| OR < 443938003 |Procedure carried out on subject|
* **v2: **OBX-10
* **rim: **interpretationCode

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): appliesTo
  * C: 
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.appliesTo```**Short description**Reference range population**Definition**Codes to indicate the target population this reference range applies to. For example, a reference range may be based on the normal population or a particular sex or race. Multiple `appliesTo` are interpreted as an "AND" of the target populations. For example, to represent a target population of African American females, both a code of female and a code for African American would be used.**Requirements**Need to be able to identify the target population for proper interpretation.**Comments**This SHOULD be populated if there is more than one range. If this element is not present then the normal population is assumed.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes identifying the population the reference range applies to.[ObservationReferenceRangeAppliesToCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-referencerange-appliesto.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 260245000 |Findings values| OR < 365860008 |General clinical state finding| OR < 250171008 |Clinical history or observation findings| OR < 415229000 |Racial group| OR < 365400002 |Finding of puberty stage| OR < 443938003 |Procedure carried out on subject|
* **v2: **OBX-10
* **rim: **interpretationCode

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): age
  * C: C
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Range](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Range.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.age```**Short description**Applicable age range, if relevant**Definition**The age at which this reference range is applicable. This is a neonatal age (e.g. number of weeks at term) if the meaning says so.**Requirements**Some analytes vary greatly over age.**Comments**The stated low and high value are assumed to have arbitrarily high precision when it comes to determining which values are in the range. I.e. 1.99 is not in the range 2 -> 3.**Data type**[Range](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Range.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **rng-2: **If present, low SHALL have a lower value than high
`low.empty() or high.empty() or (low <= high)`
**Mappings*** **rim: **n/a
* **v2: **NR and also possibly SN (but see also quantity)
* **rim: **IVL<QTY[not(type="TS")]> [lowClosed="true" and highClosed="true"]or URG<QTY[not(type="TS")]>
* **rim: **outboundRelationship[typeCode=PRCN].targetObservationCriterion[code="age"].value

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): text
  * C: 
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.referenceRange.text```**Short description**Text based reference range in an observation**Definition**Text based reference range in an observation which may be used when a quantitative range is not appropriate for an observation. An example would be a reference value of "Negative" or a list or table of "normals".**Comments**Note that FHIR strings SHALL NOT exceed 1MB in size**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **OBX-7
* **rim: **value:ST

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): hasMember
  * C: ΣC
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([MolecularSequence](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MolecularSequence.json) | [Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json) | [QuestionnaireResponse](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-QuestionnaireResponse.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.hasMember```**Short description**Related resource that belongs to the Observation group**Definition**This observation is a group observation (e.g. a battery, a panel of tests, a set of vital sign measurements) that includes the target as a member of the group.**Comments**When using this element, an observation will typically have either a value or a set of related resources, although both may be present in some cases. For a discussion on the ways Observations can assembled in groups together, see [Notes](http://hl7.org/fhir/R4/observation.html#obsgrouping) below. Note that a system may calculate results from [QuestionnaireResponse](http://hl7.org/fhir/R4/questionnaireresponse.html) into a final score and represent the score as an Observation.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([MolecularSequence](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MolecularSequence.json) | [Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json) | [QuestionnaireResponse](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-QuestionnaireResponse.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **v2: **Relationships established by OBX-4 usage
* **rim: **outBoundRelationship

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): derivedFrom
  * C: ΣC
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([ImagingStudy](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImagingStudy.json) | [Media](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Media.json) | [MolecularSequence](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MolecularSequence.json) | [Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json) | [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json) | [USCoreQuestionnaireResponseProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-questionnaireresponse.json))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.derivedFrom```**Short description**𝗔𝗗𝗗𝗜𝗧𝗜𝗢𝗡𝗔𝗟 𝗨𝗦𝗖𝗗𝗜: US Core Profiles or other resource the observation is made from**Definition**US Core Observations, DocumentReference, QuestionnaireResponse or other resource from which this observation value is derived.**Comments**All the reference choices that are listed in this element can represent clinical observations and other measurements that may be the source for a derived value. The most common reference will be another Observation. For a discussion on the ways Observations can assembled in groups together, see [Notes](http://hl7.org/fhir/R4/observation.html#obsgrouping) below.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([ImagingStudy](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImagingStudy.json) | [Media](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Media.json) | [MolecularSequence](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MolecularSequence.json) | [Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json) | [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json) | [USCoreQuestionnaireResponseProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-questionnaireresponse.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **v2: **Relationships established by OBX-4 usage
* **rim: **.targetObservation

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): component
  * C: Σ
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component```**Short description**Component results**Definition**Some observations have multiple component observations. These component observations are expressed as separate code value pairs that share the same attributes. Examples include systolic and diastolic component observations for blood pressure measurement and multiple component observations for genetics observations.**Requirements**Component observations share the same attributes in the Observation resource as the primary observation and are always treated a part of a single observation (they are not separable). However, the reference range for the primary observation value is not inherited by the component values and is required when appropriate for each component observation.**Comments**For a discussion on the ways Observations can be assembled in groups together see [Notes](http://hl7.org/fhir/R4/observation.html#notes) below.**Data type**[BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **containment by OBX-4?
* **rim: **outBoundRelationship[typeCode=COMP]

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): id
  * C: 
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): extension
  * C: C
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): modifierExtension
  * C: Σ?!C
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component.modifierExtension```**Short description**Extensions that cannot be ignored even if unrecognized**Alternate names**extensions, user content, modifiers**Definition**May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself).**Requirements**Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension).**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): code
  * C: Σ
  * : 1..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component.code```**Short description**Type of component observation (code / type)**Definition**Describes what was observed. Sometimes this is called the observation "code".**Requirements**Knowing what kind of observation is being made is essential to understanding the observation.**Comments****All** code-value and component.code-component.value pairs need to be taken into account to correctly understand the meaning of the observation.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes identifying names of simple observations.[LOINCCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-codes.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.what[x]
* **sct-concept: **< 363787002 |Observable entity| OR < 386053000 |Evaluation procedure|
* **v2: **OBX-3
* **rim: **code

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): value[x]
  * C: Σ
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): 
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component.value[x]```**Short description**Actual component result**Definition**The information determined as a result of making the observation, if the information has a simple value.**Requirements**An observation exists to have a value, though it might not if it is in error, or if it represents a group of observations.**Comments**Used when observation has a set of component observations. An observation may have both a value (e.g. an Apgar score) and component observations (the observations from which the Apgar score was derived). If a value is present, the datatype for this element should be determined by Observation.code. A CodeableConcept with just a text would be used instead of a string if the field was usually coded, or if the type associated with the Observation.code defines a coded value. For additional guidance, see the [Notes section](http://hl7.org/fhir/R4/observation.html#notes) below.**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **sct-concept: **363714003 |Interprets| < 441742003 |Evaluation finding|
* **v2: **OBX.2, OBX.5, OBX.6
* **rim: **value
* **sct-attr: **363714003 |Interprets|

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueBoolean
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [boolean](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-boolean.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[boolean](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-boolean.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueCodeableConcept
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueDateTime
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueInteger
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [integer](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-integer.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[integer](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-integer.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valuePeriod
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueQuantity
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Quantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Quantity.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[Quantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Quantity.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueRange
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Range](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Range.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[Range](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Range.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueRatio
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [Ratio](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Ratio.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[Ratio](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Ratio.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueSampledData
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [SampledData](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SampledData.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[SampledData](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SampledData.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueString
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): valueTime
  * C: 
  * : 
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [time](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-time.json)
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Data type**[time](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-time.json)
* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): dataAbsentReason
  * C: C
  * : 0..1
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component.dataAbsentReason```**Short description**Why the component result is missing**Definition**Provides a reason why the expected value in the element Observation.component.value[x] is missing.**Requirements**For many results it is necessary to handle exceptional values in measurements.**Comments**"Null" or exceptional values can be represented two ways in FHIR Observations. One way is to simply include them in the value set and represent the exceptions in the value. For example, measurement values for a serology test could be "detected", "not detected", "inconclusive", or "test not done".The alternate way is to use the value element for actual observations and use the explicit dataAbsentReason element to record exceptional values. For example, the dataAbsentReason code "error" could be used when the measurement was not completed. Because of these options, use-case agreements are required to interpret general observations for exceptional values.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes specifying why the result (`Observation.value[x]`) is missing.[DataAbsentReason](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-data-absent-reason.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-6****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **v2: **N/A
* **rim: **value.nullFlavor

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): interpretation
  * C: 
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component.interpretation```**Short description**High, low, normal, etc.**Alternate names**Abnormal Flag**Definition**A categorical assessment of an observation value. For example, high, low, normal.**Requirements**For some results, particularly numeric results, an interpretation is necessary to fully understand the significance of a result.**Comments**Historically used for laboratory results (known as 'abnormal flag' ), its use extends to other use cases where coded interpretations are relevant. Often reported as one or more simple compact codes this element is often placed adjacent to the result value in reports and flow sheets to signal the meaning/normalcy status of the result.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Codes identifying interpretations of observations.[ObservationInterpretationCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-interpretation.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 260245000 |Findings values|
* **v2: **OBX-8
* **rim: **interpretationCode
* **sct-attr: **363713009 |Has interpretation|

* **BehavioralHealthGrantInfo** ([Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json)): referenceRange
  * C: 
  * : 0..*
  * [USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json): see ([referenceRange](#Observation.referenceRange))
  * There are no (further) constraints on this element**Element id**```Observation```**Short description**assessment observation**Alternate names**Vital Signs, Measurement, Results, Tests**Definition**Measurements and simple assertions made about a patient, device or other subject.**Comments**Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc.**Data type**[USCoreSimpleObservationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-simple-observation.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]: There are no (further) constraints on this element**Element id**```Observation.component.referenceRange```**Short description**Provides guide for interpretation of component result**Definition**Guidance on how to interpret the value by comparison to a normal or recommended range.**Requirements**Knowing what values are considered "normal" can help evaluate the significance of a particular result. Need to be able to provide multiple reference ranges for different contexts.**Comments**Most observations only have one generic reference range. Systems MAY choose to restrict to only supplying the relevant reference range based on knowledge about the patient (e.g., specific to the patient's age, gender, weight and other factors), but this might not be possible or appropriate. Whenever more than one reference range is supplied, the differences between them SHOULD be provided in the reference range and/or age properties.**Mappings*** **v2: **OBX.7
* **rim: **outboundRelationship[typeCode=REFV]/target[classCode=OBS, moodCode=EVN]


| | |
| :--- | :--- |
| Observation | C |
| Short | assessment observation |
| Definition | Measurements and simple assertions made about a patient, device or other subject. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| Alias | Vital Signs, Measurement, Results, Tests |
| Comments | Used for simple observations such as device measurements, laboratory atomic results, vital signs, height, weight, smoking status, comments, etc. Other resources are used to provide context for observations such as laboratory reports, etc. |
| Constraints | * **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
* **obs-7: **If Observation.code is the same as an Observation.component.code then the value element associated with the code SHALL NOT be present
`value.empty() or component.code.where(coding.intersect(%resource.code.coding).exists()).empty()`
* **obs-6: **dataAbsentReason SHALL only be present if Observation.value[x] is not present
`dataAbsentReason.empty() or value.empty()`
 |
| Mappings | * **rim: **Entity. Role, or Act
* **workflow: **Event
* **sct-concept: **< 363787002 |Observable entity|
* **v2: **OBX
* **rim: **Observation[classCode=OBS, moodCode=EVN]
 |
| Observation.id | Σ |
| Short | Logical id of this artifact |
| Definition | The logical id of the resource, as used in the URL for the resource. Once assigned, this value never changes. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-id.json) |
| Summary | True |
| Comments | The only time that a resource does not have an id is when it is being submitted to the server using a create operation. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
 |
| Observation.meta | Σ |
| Short | Metadata about the resource |
| Definition | The metadata about the resource. This is content that is maintained by the infrastructure. Changes to the content might not always be associated with version changes to the resource. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Meta](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Meta.json) |
| Summary | True |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Observation.implicitRules | Σ?! |
| Short | A set of rules under which this content was created |
| Definition | A reference to a set of rules that were followed when the resource was constructed, and which must be understood when processing the content. Often, this is a reference to an implementation guide that defines the special rules along with other profiles etc. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Comments | Asserting this rule set restricts the content to be only understood by a limited set of trading partners. This inherently limits the usefulness of the data in the long term. However, the existing health eco-system is highly fractured, and not yet ready to define, collect, and exchange data in a generally computable sense. Wherever possible, implementers and/or specification writers should avoid using this element. Often, when used, the URL is a reference to an implementation guide that defines these special rules as part of it's narrative along with other profiles, value sets, etc. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
 |
| Observation.language |  |
| Short | Language of the resource content |
| Definition | The base language in which the resource is written. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | A human language.[CommonLanguages](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-languages.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Binding extensions**

 |
| Comments | Language is provided to support indexing and accessibility (typically, services such as text to speech use the language tag). The html language tag in the narrative applies to the narrative. The language tag on the resource may be used to specify the language of other presentations generated from the data in the resource. Not all the content has to be in the base language. The Resource.language should not be assumed to apply to the narrative automatically. If a language is specified, it should it also be specified on the div element in the html (see rules in HTML5 for information about the relationship between xml:lang and the html lang attribute). |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
 |
| Observation.text |  |
| Short | Text summary of the resource, for human interpretation |
| Definition | A human-readable narrative that contains a summary of the resource and can be used to represent the content of the resource to a human. The narrative need not encode all the structured data, but is required to contain sufficient detail to make it "clinically safe" for a human to just read the narrative. Resource definitions may define what content should be represented in the narrative to ensure clinical safety. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Narrative](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Narrative.json) |
| Alias | narrative, html, xhtml, display |
| Comments | Contained resources do not have narrative. Resources that are not contained SHOULD have a narrative. In some cases, a resource may only have text with little or no additional discrete data (as long as all minOccurs=1 elements are satisfied). This may be necessary for data from legacy systems where information is captured as a "text blob" or where text is additionally entered raw or narrated and encoded information is added later. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
* **rim: **Act.text?
 |
| Observation.contained |  |
| Short | Contained, inline Resources |
| Definition | These resources do not have an independent existence apart from the resource that contains them - they cannot be identified independently, and nor can they have their own independent transaction scope. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json) |
| Alias | inline resources, anonymous resources, contained resources |
| Comments | This should never be done when the content can be identified properly, as once identification is lost, it is extremely difficult (and context dependent) to restore it again. Contained resources may have profiles and tags In their meta elements, but SHALL NOT have security labels. |
| Mappings | * **rim: **Entity. Role, or Act
* **rim: **N/A
 |
| Observation.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the resource. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by url(Value)Extensions are always sliced by (at least) url |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Observation.extension:program-info | C |
| Short | Program information including program ID and grant number |
| Definition | This complex extension defines the representation of Grant Program ID as well as grant number. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)(Complex) |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Observation.modifierExtension | ?!C |
| Short | Extensions that cannot be ignored |
| Definition | May be used to represent additional information that is not part of the basic definition of the resource and that modifies the understanding of the element that contains it and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer is allowed to define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Alias | extensions, user content |
| Requirements | Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension). |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by url(Value)Extensions are always sliced by (at least) url |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Observation.identifier | Σ |
| Short | Business Identifier for observation |
| Definition | A unique identifier assigned to this observation. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json) |
| Summary | True |
| Requirements | Allows observations to be distinguished and referenced. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CX / EI (occasionally, more often EI maps to a resource id or a URL)
* **rim: **II - The Identifier class is a little looser than the v3 type II because it allows URIs as well as registered OIDs or GUIDs. Also maps to Role[classCode=IDENT]
* **servd: **Identifier
* **workflow: **Event.identifier
* **w5: **FiveWs.identifier
* **v2: **OBX.21 For OBX segments from systems without OBX-21 support a combination of ORC/OBR and OBX must be negotiated between trading partners to uniquely identify the OBX segment. Depending on how V2 has been implemented each of these may be an option: 1) OBR-3 + OBX-3 + OBX-4 or 2) OBR-3 + OBR-4 + OBX-3 + OBX-4 or 2) some other way to uniquely ID the OBR/ORC + OBX-3 + OBX-4.
* **rim: **id
 |
| Observation.basedOn | ΣC |
| Short | Fulfills plan, proposal or order |
| Definition | A plan, proposal or order that is fulfilled in whole or in part by this event. For example, a MedicationRequest may require a patient to have laboratory test performed before it is dispensed. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([CarePlan](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CarePlan.json) | [DeviceRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DeviceRequest.json) | [ImmunizationRecommendation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImmunizationRecommendation.json) | [MedicationRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationRequest.json) | [NutritionOrder](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-NutritionOrder.json) | [ServiceRequest](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ServiceRequest.json)) |
| Summary | True |
| Alias | Fulfills |
| Requirements | Allows tracing of authorization for the event and tracking whether proposals/recommendations were acted upon. |
| Comments | References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.basedOn
* **v2: **ORC
* **rim: **.inboundRelationship[typeCode=COMP].source[moodCode=EVN]
 |
| Observation.partOf | ΣC |
| Short | Part of referenced event |
| Definition | A larger event of which this particular Observation is a component or step. For example, an observation as part of a procedure. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([ImagingStudy](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImagingStudy.json) | [Immunization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Immunization.json) | [MedicationAdministration](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationAdministration.json) | [MedicationDispense](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationDispense.json) | [MedicationStatement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MedicationStatement.json) | [Procedure](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Procedure.json)) |
| Summary | True |
| Alias | Container |
| Comments | To link an Observation to an Encounter use `encounter`. See the [Notes](http://hl7.org/fhir/R4/observation.html#obsgrouping) below for guidance on referencing another Observation. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.partOf
* **v2: **Varies by domain
* **rim: **.outboundRelationship[typeCode=FLFS].target
 |
| Observation.status | SΣ?! |
| Short | registered | preliminary | final | amended + |
| Definition | The status of the result value. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes providing the status of an observation.[ObservationStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-observation-status.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Requirements | Need to track the status of individual results. Some results are finalized before the whole report is finalized. |
| Comments | This element is labeled as a modifier because the status contains codes that mark the resource as not currently valid. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **workflow: **Event.status
* **w5: **FiveWs.status
* **sct-concept: **< 445584004 |Report by finality status|
* **v2: **OBX-11
* **rim: **status Amended & Final are differentiated by whether it is the subject of a ControlAct event with a type of "revise"
 |
| Observation.category | S |
| Short | Classification of type of observation |
| Definition | A code that classifies the general type of observation being made. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes for high level observation categories.[ObservationCategoryCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-category.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Requirements | Used for filtering what observations are retrieved and displayed. |
| Comments | In addition to the required category valueset, this element allows various categorization schemes based on the owner’s definition of the category and effectively multiple categories can be used at once. The level of granularity is defined by the category concepts in the value set. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by $this(Pattern) |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code
 |
| Observation.category:us-core | S |
| Short | Classification of type of observation |
| Definition | A code that classifies the general type of observation being made. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Note that other codes are permitted, see [Required Bindings When Slicing by Value Sets](general-requirements.html#required-bindings-when-slicing-by-valuesets)[USCoreSimpleObservationCategory](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/ValueSet-us-core-simple-observation-category.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Requirements | Used for filtering what observations are retrieved and displayed. |
| Comments | In addition to the required category valueset, this element allows various categorization schemes based on the owner’s definition of the category and effectively multiple categories can be used at once. The level of granularity is defined by the category concepts in the value set. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code
 |
| Observation.category:bh_funding | S |
| Short | Classification of type of observation |
| Definition | A code that classifies the general type of observation being made. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes for high level observation categories.[BehavioralHealthProgramFundingTypes](ig-technical_artifacts-artifacts-valueset-bh-funding-types.md) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Requirements | Used for filtering what observations are retrieved and displayed. |
| Comments | In addition to the required category valueset, this element allows various categorization schemes based on the owner’s definition of the category and effectively multiple categories can be used at once. The level of granularity is defined by the category concepts in the value set. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code
 |
| Observation.code | SΣ |
| Short | Type of observation (code / type) |
| Definition | Describes what was observed. Sometimes this is called the observation "name". |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes identifying names of simple observations.[LOINCCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-codes.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Alias | Name |
| Requirements | Knowing what kind of observation is being made is essential to understanding the observation. |
| Comments | **All** code-value and, if present, component.code-component.value pairs need to be taken into account to correctly understand the meaning of the observation. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **workflow: **Event.code
* **w5: **FiveWs.what[x]
* **sct-concept: **< 363787002 |Observable entity| OR < 386053000 |Evaluation procedure|
* **v2: **OBX-3
* **rim: **code
* **sct-attr: **116680003 |Is a|
 |
| Observation.subject | SΣC |
| Short | Who and/or what the observation is about |
| Definition | The patient, or group of patients, location, or device this observation is about and into whose record the observation is placed. If the actual focus of the observation is different from the subject (or a sample of, part, or region of the subject), the `focus` element or the `code` itself specifies the actual focus of the observation. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [Group](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Group.json) | [USCoreLocationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-location.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) S ) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Requirements | Observations have no value if you don't know who or what they're about. |
| Comments | One would expect this element to be a cardinality of 1..1. The only circumstance in which the subject can be missing is when the observation is made by a device that does not know the patient. In this case, the observation SHALL be matched to a patient through some context/channel matching technique, and at this point, the observation should be updated. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.subject
* **w5: **FiveWs.subject[x]
* **v2: **PID-3
* **rim: **participation[typeCode=RTGT] 
* **w5: **FiveWs.subject
 |
| Observation.focus | ΣC |
| Short | What the observation is about, when it is not about the subject of record |
| Definition | The actual focus of an observation when it is not the patient of record representing something or someone associated with the patient such as a spouse, parent, fetus, or donor. For example, fetus observations in a mother's record. The focus of an observation could also be an existing condition, an intervention, the subject's diet, another observation of the subject, or a body structure such as tumor or implanted device. An example use case would be using the Observation resource to capture whether the mother is trained to change her child's tracheostomy tube. In this example, the child is the patient of record and the mother is the focus. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json)) |
| Summary | True |
| Comments | Typically, an observation is made about the subject - a patient, or group of patients, location, or device - and the distinction between the subject and what is directly measured for an observation is specified in the observation code itself ( e.g., "Blood Glucose") and does not need to be represented separately using this element. Use `specimen` if a reference to a specimen is required. If a code is required instead of a resource use either `bodysite` for bodysites or the standard extension [focusCode](http://hl7.org/fhir/R4/extension-observation-focuscode.html). |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **w5: **FiveWs.subject[x]
* **v2: **OBX-3
* **rim: **participation[typeCode=SBJ]
* **w5: **FiveWs.subject
 |
| Observation.encounter | ΣC |
| Short | Healthcare event during which this observation is made |
| Definition | The healthcare event (e.g. a patient and healthcare provider interaction) during which this observation is made. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Encounter](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Encounter.json)) |
| Summary | True |
| Alias | Context |
| Requirements | For some observations it may be important to know the link between an observation and a particular encounter. |
| Comments | This will typically be the encounter the event occurred within, but some events may be initiated prior to or after the official completion of an encounter but still be tied to the context of the encounter (e.g. pre-admission laboratory tests). |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.context
* **w5: **FiveWs.context
* **v2: **PV1
* **rim: **inboundRelationship[typeCode=COMP].source[classCode=ENC, moodCode=EVN]
 |
| Observation.effective[x] | SΣ |
| Short | Clinically relevant time/time-period for observation |
| Definition | The time or time-period the observed value is asserted as being true. For biological subjects - e.g., human patients - this is usually called the "physiologically relevant time". |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json) S  | [instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json) | [Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json) | [Timing](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Timing.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Alias | Occurrence |
| Requirements | Knowing when an observation was deemed true is important to its relevance as well as determining trends. |
| Comments | At least a date should be present unless this observation is a historical report. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **workflow: **Event.occurrence[x]
* **w5: **FiveWs.done[x]
* **v2: **OBX-14, and/or OBX-19 after v2.4 (depends on who observation made)
* **rim: **effectiveTime
 |
| Observation.issued | Σ |
| Short | Date/Time this version was made available |
| Definition | The date and time this version of the observation was made available to providers, typically after the results have been reviewed and verified. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json) |
| Summary | True |
| Comments | For Observations that don’t require review and verification, it may be the same as the [`lastUpdated` ](http://hl7.org/fhir/R4/resource-definitions.html#Meta.lastUpdated) time of the resource itself. For Observations that do require review and verification for certain updates, it might not be the same as the `lastUpdated` time of the resource itself due to a non-clinically significant update that doesn’t require the new version to be reviewed and verified again. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **w5: **FiveWs.recorded
* **v2: **OBR.22 (or MSH.7), or perhaps OBX-19 (depends on who observation made)
* **rim: **participation[typeCode=AUT].time
 |
| Observation.performer | SΣC |
| Short | Who is responsible for the observation |
| Definition | Who was responsible for asserting the observed value as "true". |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([USCoreOrganizationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-organization.json)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Requirements | May give a degree of confidence in the observation and also indicates where follow-up questions should be directed. |
| Comments | References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.performer.actor
* **w5: **FiveWs.actor
* **v2: **OBX.15 / (Practitioner) OBX-16, PRT-5:PRT-4='RO' / (Device) OBX-18 , PRT-10:PRT-4='EQUIP' / (Organization) OBX-23, PRT-8:PRT-4='PO'
* **rim: **participation[typeCode=PRF]
 |
| Observation.value[x] | SΣC |
| Short | Actual result |
| Definition | The information determined as a result of making the observation, if the information has a simple value. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) S  |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | [BehavioralHealthProgramFundingTypes](ig-technical_artifacts-artifacts-valueset-bh-funding-types.md) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Requirements | An observation exists to have a value, though it might not if it is in error, or if it represents a group of observations. |
| Comments | An observation may have; 1) a single value here, 2) both a value and a set of related or component values, or 3) only a set of related or component values. If a value is present, the datatype for this element should be determined by Observation.code. A CodeableConcept with just a text would be used instead of a string if the field was usually coded, or if the type associated with the Observation.code defines a coded value. For additional guidance, see the [Notes section](http://hl7.org/fhir/R4/observation.html#notes) below. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-7** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **sct-concept: **< 441742003 |Evaluation finding|
* **v2: **OBX.2, OBX.5, OBX.6
* **rim: **value
* **sct-attr: **363714003 |Interprets|
 |
| Observation.dataAbsentReason | C |
| Short | Why the result is missing |
| Definition | Provides a reason why the expected value in the element Observation.value[x] is missing. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes specifying why the result (`Observation.value[x]`) is missing.[DataAbsentReason](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-data-absent-reason.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible)) |
| Requirements | For many results it is necessary to handle exceptional values in measurements. |
| Comments | Null or exceptional values can be represented two ways in FHIR Observations. One way is to simply include them in the value set and represent the exceptions in the value. For example, measurement values for a serology test could be "detected", "not detected", "inconclusive", or "specimen unsatisfactory".The alternate way is to use the value element for actual observations and use the explicit dataAbsentReason element to record exceptional values. For example, the dataAbsentReason code "error" could be used when the measurement was not completed. Note that an observation may only be reported if there are values to report. For example differential cell counts values may be reported only when > 0. Because of these options, use-case agreements are required to interpret general observations for null or exceptional values. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-6** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **v2: **N/A
* **rim: **value.nullFlavor
 |
| Observation.interpretation |  |
| Short | High, low, normal, etc. |
| Definition | A categorical assessment of an observation value. For example, high, low, normal. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes identifying interpretations of observations.[ObservationInterpretationCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-interpretation.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible)) |
| Alias | Abnormal Flag |
| Requirements | For some results, particularly numeric results, an interpretation is necessary to fully understand the significance of a result. |
| Comments | Historically used for laboratory results (known as 'abnormal flag' ), its use extends to other use cases where coded interpretations are relevant. Often reported as one or more simple compact codes this element is often placed adjacent to the result value in reports and flow sheets to signal the meaning/normalcy status of the result. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 260245000 |Findings values|
* **v2: **OBX-8
* **rim: **interpretationCode
* **sct-attr: **363713009 |Has interpretation|
 |
| Observation.note |  |
| Short | Comments about the observation |
| Definition | Comments about the observation or the results. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Annotation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Annotation.json) |
| Requirements | Need to be able to provide free text additional information. |
| Comments | May include general statements about the observation, or statements about significant, unexpected or unreliable results values, or information about its source when relevant to its interpretation. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **N/A
* **rim: **Act
* **v2: **NTE.3 (partner NTE to OBX, or sometimes another (child?) OBX)
* **rim: **subjectOf.observationEvent[code="annotation"].value
 |
| Observation.bodySite |  |
| Short | Observed body part |
| Definition | Indicates the site on the subject's body where the observation was made (i.e. the target site). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes describing anatomical locations. May include laterality.[SNOMEDCTBodyStructures](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-body-site.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example)) |
| Comments | Only used if not implicit in code found in Observation.code. In many systems, this may be represented as a related observation instead of an inline component.If the use case requires BodySite to be handled as a separate resource (e.g. to identify and track separately) then use the standard extension[ bodySite](http://hl7.org/fhir/R4/extension-bodysite.html). |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 123037004 |Body structure|
* **v2: **OBX-20
* **rim: **targetSiteCode
* **sct-attr: **718497002 |Inherent location|
 |
| Observation.method |  |
| Short | How it was done |
| Definition | Indicates the mechanism used to perform the observation. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Methods for simple observations.[ObservationMethods](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-methods.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example)) |
| Requirements | In some cases, method can impact results and is thus used for determining whether results can be compared or determining significance of results. |
| Comments | Only used if not implicit in code for Observation.code. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **v2: **OBX-17
* **rim: **methodCode
 |
| Observation.specimen | C |
| Short | Specimen used for this observation |
| Definition | The specimen that was used when this observation was made. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Specimen](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Specimen.json)) |
| Comments | Should only be used if not implicit in code found in `Observation.code`. Observations are not made on specimens themselves; they are made on a subject, but in many cases by the means of a specimen. Note that although specimens are often involved, they are not always tracked and reported explicitly. Also note that observation resources may be used in contexts that track the specimen explicitly (e.g. Diagnostic Report). |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **sct-concept: **< 123038009 |Specimen|
* **v2: **SPM segment
* **rim: **participation[typeCode=SPC].specimen
* **sct-attr: **704319004 |Inherent in|
 |
| Observation.device | C |
| Short | (Measurement) Device |
| Definition | The device used to generate the observation data. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [DeviceMetric](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DeviceMetric.json)) |
| Comments | Note that this is not meant to represent a device involved in the transmission of the result, e.g., a gateway. Such devices may be documented using the Provenance resource where relevant. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **sct-concept: **< 49062001 |Device|
* **v2: **OBX-17 / PRT -10
* **rim: **participation[typeCode=DEV]
* **sct-attr: **424226004 |Using device|
 |
| Observation.referenceRange | C |
| Short | Provides guide for interpretation |
| Definition | Guidance on how to interpret the value by comparison to a normal or recommended range. Multiple reference ranges are interpreted as an "OR". In other words, to represent two distinct target populations, two `referenceRange` elements would be used. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json) |
| Requirements | Knowing what values are considered "normal" can help evaluate the significance of a particular result. Need to be able to provide multiple reference ranges for different contexts. |
| Comments | Most observations only have one generic reference range. Systems MAY choose to restrict to only supplying the relevant reference range based on knowledge about the patient (e.g., specific to the patient's age, gender, weight and other factors), but this might not be possible or appropriate. Whenever more than one reference range is supplied, the differences between them SHOULD be provided in the reference range and/or age properties. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **obs-3: **Must have at least a low or a high or text
`low.exists() or high.exists() or text.exists()`
 |
| Mappings | * **rim: **n/a
* **v2: **OBX.7
* **rim: **outboundRelationship[typeCode=REFV]/target[classCode=OBS, moodCode=EVN]
 |
| Observation.referenceRange.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| Observation.referenceRange.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by url(Value)Extensions are always sliced by (at least) url |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Observation.referenceRange.modifierExtension | Σ?!C |
| Short | Extensions that cannot be ignored even if unrecognized |
| Definition | May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Alias | extensions, user content, modifiers |
| Requirements | Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension). |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Observation.referenceRange.low | C |
| Short | Low Range, if relevant |
| Definition | The value of the low bound of the reference range. The low bound of the reference range endpoint is inclusive of the value (e.g. reference range is >=5 - <=9). If the low bound is omitted, it is assumed to be meaningless (e.g. reference range is <=2.3). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [SimpleQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SimpleQuantity.json) |
| Comments | The context of use may frequently define what kind of quantity this is and therefore what kind of units can be used. The context of use may also restrict the values for the comparator. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-3** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **qty-3: **If a code for the unit is present, the system SHALL also be present
`code.empty() or system.exists()`
* **sqty-1: **The comparator is not used on a SimpleQuantity
`comparator.empty()`
 |
| Mappings | * **rim: **n/a
* **v2: **SN (see also Range) or CQ
* **rim: **PQ, IVL<PQ>, MO, CO, depending on the values
* **v2: **OBX-7
* **rim: **value:IVL_PQ.low
 |
| Observation.referenceRange.high | C |
| Short | High Range, if relevant |
| Definition | The value of the high bound of the reference range. The high bound of the reference range endpoint is inclusive of the value (e.g. reference range is >=5 - <=9). If the high bound is omitted, it is assumed to be meaningless (e.g. reference range is >= 2.3). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [SimpleQuantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SimpleQuantity.json) |
| Comments | The context of use may frequently define what kind of quantity this is and therefore what kind of units can be used. The context of use may also restrict the values for the comparator. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-3** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **qty-3: **If a code for the unit is present, the system SHALL also be present
`code.empty() or system.exists()`
* **sqty-1: **The comparator is not used on a SimpleQuantity
`comparator.empty()`
 |
| Mappings | * **rim: **n/a
* **v2: **SN (see also Range) or CQ
* **rim: **PQ, IVL<PQ>, MO, CO, depending on the values
* **v2: **OBX-7
* **rim: **value:IVL_PQ.high
 |
| Observation.referenceRange.type |  |
| Short | Reference range qualifier |
| Definition | Codes to indicate the what part of the targeted reference population it applies to. For example, the normal or therapeutic range. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Code for the meaning of a reference range.[ObservationReferenceRangeMeaningCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-referencerange-meaning.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred)) |
| Requirements | Need to be able to say what kind of reference range this is - normal, recommended, therapeutic, etc., - for proper interpretation. |
| Comments | This SHOULD be populated if there is more than one range. If this element is not present then the normal range is assumed. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 260245000 |Findings values| OR < 365860008 |General clinical state finding| OR < 250171008 |Clinical history or observation findings| OR < 415229000 |Racial group| OR < 365400002 |Finding of puberty stage| OR < 443938003 |Procedure carried out on subject|
* **v2: **OBX-10
* **rim: **interpretationCode
 |
| Observation.referenceRange.appliesTo |  |
| Short | Reference range population |
| Definition | Codes to indicate the target population this reference range applies to. For example, a reference range may be based on the normal population or a particular sex or race. Multiple `appliesTo` are interpreted as an "AND" of the target populations. For example, to represent a target population of African American females, both a code of female and a code for African American would be used. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes identifying the population the reference range applies to.[ObservationReferenceRangeAppliesToCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-referencerange-appliesto.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example)) |
| Requirements | Need to be able to identify the target population for proper interpretation. |
| Comments | This SHOULD be populated if there is more than one range. If this element is not present then the normal population is assumed. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 260245000 |Findings values| OR < 365860008 |General clinical state finding| OR < 250171008 |Clinical history or observation findings| OR < 415229000 |Racial group| OR < 365400002 |Finding of puberty stage| OR < 443938003 |Procedure carried out on subject|
* **v2: **OBX-10
* **rim: **interpretationCode
 |
| Observation.referenceRange.age | C |
| Short | Applicable age range, if relevant |
| Definition | The age at which this reference range is applicable. This is a neonatal age (e.g. number of weeks at term) if the meaning says so. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Range](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Range.json) |
| Requirements | Some analytes vary greatly over age. |
| Comments | The stated low and high value are assumed to have arbitrarily high precision when it comes to determining which values are in the range. I.e. 1.99 is not in the range 2 -> 3. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **rng-2: **If present, low SHALL have a lower value than high
`low.empty() or high.empty() or (low <= high)`
 |
| Mappings | * **rim: **n/a
* **v2: **NR and also possibly SN (but see also quantity)
* **rim: **IVL<QTY[not(type="TS")]> [lowClosed="true" and highClosed="true"]or URG<QTY[not(type="TS")]>
* **rim: **outboundRelationship[typeCode=PRCN].targetObservationCriterion[code="age"].value
 |
| Observation.referenceRange.text |  |
| Short | Text based reference range in an observation |
| Definition | Text based reference range in an observation which may be used when a quantitative range is not appropriate for an observation. An example would be a reference value of "Negative" or a list or table of "normals". |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Comments | Note that FHIR strings SHALL NOT exceed 1MB in size |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **OBX-7
* **rim: **value:ST
 |
| Observation.hasMember | ΣC |
| Short | Related resource that belongs to the Observation group |
| Definition | This observation is a group observation (e.g. a battery, a panel of tests, a set of vital sign measurements) that includes the target as a member of the group. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([MolecularSequence](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MolecularSequence.json) | [Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json) | [QuestionnaireResponse](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-QuestionnaireResponse.json)) |
| Summary | True |
| Comments | When using this element, an observation will typically have either a value or a set of related resources, although both may be present in some cases. For a discussion on the ways Observations can assembled in groups together, see [Notes](http://hl7.org/fhir/R4/observation.html#obsgrouping) below. Note that a system may calculate results from [QuestionnaireResponse](http://hl7.org/fhir/R4/questionnaireresponse.html) into a final score and represent the score as an Observation. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **v2: **Relationships established by OBX-4 usage
* **rim: **outBoundRelationship
 |
| Observation.derivedFrom | ΣC |
| Short | 𝗔𝗗𝗗𝗜𝗧𝗜𝗢𝗡𝗔𝗟 𝗨𝗦𝗖𝗗𝗜: US Core Profiles or other resource the observation is made from |
| Definition | US Core Observations, DocumentReference, QuestionnaireResponse or other resource from which this observation value is derived. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([ImagingStudy](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ImagingStudy.json) | [Media](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Media.json) | [MolecularSequence](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-MolecularSequence.json) | [Observation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Observation.json) | [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json) | [USCoreQuestionnaireResponseProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-questionnaireresponse.json)) |
| Summary | True |
| Comments | All the reference choices that are listed in this element can represent clinical observations and other measurements that may be the source for a derived value. The most common reference will be another Observation. For a discussion on the ways Observations can assembled in groups together, see [Notes](http://hl7.org/fhir/R4/observation.html#obsgrouping) below. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **v2: **Relationships established by OBX-4 usage
* **rim: **.targetObservation
 |
| Observation.component | Σ |
| Short | Component results |
| Definition | Some observations have multiple component observations. These component observations are expressed as separate code value pairs that share the same attributes. Examples include systolic and diastolic component observations for blood pressure measurement and multiple component observations for genetics observations. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json) |
| Summary | True |
| Requirements | Component observations share the same attributes in the Observation resource as the primary observation and are always treated a part of a single observation (they are not separable). However, the reference range for the primary observation value is not inherited by the component values and is required when appropriate for each component observation. |
| Comments | For a discussion on the ways Observations can be assembled in groups together see [Notes](http://hl7.org/fhir/R4/observation.html#notes) below. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **containment by OBX-4?
* **rim: **outBoundRelationship[typeCode=COMP]
 |
| Observation.component.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| Observation.component.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by url(Value)Extensions are always sliced by (at least) url |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Observation.component.modifierExtension | Σ?!C |
| Short | Extensions that cannot be ignored even if unrecognized |
| Definition | May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Alias | extensions, user content, modifiers |
| Requirements | Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension). |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Observation.component.code | Σ |
| Short | Type of component observation (code / type) |
| Definition | Describes what was observed. Sometimes this is called the observation "code". |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes identifying names of simple observations.[LOINCCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-codes.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example)) |
| Summary | True |
| Requirements | Knowing what kind of observation is being made is essential to understanding the observation. |
| Comments | **All** code-value and component.code-component.value pairs need to be taken into account to correctly understand the meaning of the observation. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.what[x]
* **sct-concept: **< 363787002 |Observable entity| OR < 386053000 |Evaluation procedure|
* **v2: **OBX-3
* **rim: **code
 |
| Observation.component.value[x] | Σ |
| Short | Actual component result |
| Definition | The information determined as a result of making the observation, if the information has a simple value. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [boolean](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-boolean.json) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) | [dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json) | [integer](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-integer.json) | [Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json) | [Quantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Quantity.json) | [Range](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Range.json) | [Ratio](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Ratio.json) | [SampledData](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SampledData.json) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) | [time](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-time.json) |
| Summary | True |
| Requirements | An observation exists to have a value, though it might not if it is in error, or if it represents a group of observations. |
| Comments | Used when observation has a set of component observations. An observation may have both a value (e.g. an Apgar score) and component observations (the observations from which the Apgar score was derived). If a value is present, the datatype for this element should be determined by Observation.code. A CodeableConcept with just a text would be used instead of a string if the field was usually coded, or if the type associated with the Observation.code defines a coded value. For additional guidance, see the [Notes section](http://hl7.org/fhir/R4/observation.html#notes) below. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **sct-concept: **363714003 |Interprets| < 441742003 |Evaluation finding|
* **v2: **OBX.2, OBX.5, OBX.6
* **rim: **value
* **sct-attr: **363714003 |Interprets|
 |
| Observation.component.dataAbsentReason | C |
| Short | Why the component result is missing |
| Definition | Provides a reason why the expected value in the element Observation.component.value[x] is missing. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes specifying why the result (`Observation.value[x]`) is missing.[DataAbsentReason](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-data-absent-reason.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible)) |
| Requirements | For many results it is necessary to handle exceptional values in measurements. |
| Comments | "Null" or exceptional values can be represented two ways in FHIR Observations. One way is to simply include them in the value set and represent the exceptions in the value. For example, measurement values for a serology test could be "detected", "not detected", "inconclusive", or "test not done".The alternate way is to use the value element for actual observations and use the explicit dataAbsentReason element to record exceptional values. For example, the dataAbsentReason code "error" could be used when the measurement was not completed. Because of these options, use-case agreements are required to interpret general observations for exceptional values. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1**, **obs-6** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **v2: **N/A
* **rim: **value.nullFlavor
 |
| Observation.component.interpretation |  |
| Short | High, low, normal, etc. |
| Definition | A categorical assessment of an observation value. For example, high, low, normal. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Codes identifying interpretations of observations.[ObservationInterpretationCodes](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-observation-interpretation.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible)) |
| Alias | Abnormal Flag |
| Requirements | For some results, particularly numeric results, an interpretation is necessary to fully understand the significance of a result. |
| Comments | Historically used for laboratory results (known as 'abnormal flag' ), its use extends to other use cases where coded interpretations are relevant. Often reported as one or more simple compact codes this element is often placed adjacent to the result value in reports and flow sheets to signal the meaning/normalcy status of the result. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **sct-concept: **< 260245000 |Findings values|
* **v2: **OBX-8
* **rim: **interpretationCode
* **sct-attr: **363713009 |Has interpretation|
 |
| Observation.component.referenceRange |  |
| Short | Provides guide for interpretation of component result |
| Definition | Guidance on how to interpret the value by comparison to a normal or recommended range. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | see ([referenceRange](#Observation.referenceRange)) |
| Requirements | Knowing what values are considered "normal" can help evaluate the significance of a particular result. Need to be able to provide multiple reference ranges for different contexts. |
| Comments | Most observations only have one generic reference range. Systems MAY choose to restrict to only supplying the relevant reference range based on knowledge about the patient (e.g., specific to the patient's age, gender, weight and other factors), but this might not be possible or appropriate. Whenever more than one reference range is supplied, the differences between them SHOULD be provided in the reference range and/or age properties. |
| Mappings | * **v2: **OBX.7
* **rim: **outboundRelationship[typeCode=REFV]/target[classCode=OBS, moodCode=EVN]
 |

<
[StructureDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.id)
value
=
"
bh-grant-info
"
 />

<
[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.url)
value
=
"
http://fhir.org/guides/onc/bhp/StructureDefinition/bh-grant-info
"
 />

<
[version](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.version)
value
=
"
0.2.0
"
 />

<
[name](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.name)
value
=
"
BehavioralHealthGrantInfo
"
 />

<
[title](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.title)
value
=
"
Behavioral Health Grant Funding Information
"
 />

<
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.status)
value
=
"
active
"
 />

<
[experimental](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.experimental)
value
=
"
true
"
 />

<
[description](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.description)
value
=
"
This profile defines the structure and terminology for Observations related to Program ID, number, and funding type. Feedback is requested throughout this profile, specifically do standard concepts exist for .category, .code, and .value[x]? Also, use of a complex extension to represent both grant number and program ID.
"
 />

<
[fhirVersion](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.fhirVersion)
value
=
"
4.0.1
"
 />

<
[kind](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.kind)
value
=
"
resource
"
 />

<
[abstract](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.abstract)
value
=
"
false
"
 />

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.type)
value
=
"
Observation
"
 />

<
[baseDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.baseDefinition)
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-simple-observation
"
 />

<
[derivation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.derivation)
value
=
"
constraint
"
 />

<
[differential](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential)
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Observation.extension
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Observation.extension
"
 />

<
[slicing](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing)
>

<
[discriminator](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.discriminator)
>

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.discriminator.type)
value
=
"
value
"
 />

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.discriminator.path)
value
=
"
url
"
 />

</
discriminator
>

<
[ordered](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.ordered)
value
=
"
false
"
 />

<
[rules](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.rules)
value
=
"
open
"
 />

</
slicing
>

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Observation.extension:program-info
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Observation.extension
"
 />

<
[sliceName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.sliceName)
value
=
"
program-info
"
 />

<
[short](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.short)
value
=
"
Program information including program ID and grant number
"
 />

<
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
value
=
"
0
"
 />

<
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
value
=
"
*
"
 />

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
value
=
"
Extension
"
 />

<
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.profile)
value
=
"
http://fhir.org/guides/onc/bhp/StructureDefinition/program-info
"
 />

</
type
>

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Observation.category:bh_funding
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Observation.category
"
 />

<
[sliceName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.sliceName)
value
=
"
bh_funding
"
 />

<
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
value
=
"
0
"
 />

<
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
value
=
"
*
"
 />

<
[binding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding)
>

<
[strength](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.strength)
value
=
"
required
"
 />

<
[valueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.valueSet)
value
=
"
http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types
"
 />

</
binding
>

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Observation.performer
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Observation.performer
"
 />

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
value
=
"
Reference
"
 />

<
[targetProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.targetProfile)
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-organization
"
>

<
[extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.targetProfile.extension)
url
=
"
http://hl7.org/fhir/StructureDefinition/elementdefinition-type-must-support
"
>

<
[valueBoolean](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.targetProfile.extension.value)
value
=
"
false
"
 />

</
extension
>

</
targetProfile
>

</
type
>

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Observation.value[x]
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Observation.value[x]
"
 />

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
>

<
[extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.extension)
url
=
"
http://hl7.org/fhir/StructureDefinition/elementdefinition-type-must-support
"
>

<
[valueBoolean](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.extension.value)
value
=
"
true
"
 />

</
extension
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
value
=
"
CodeableConcept
"
 />

</
type
>

<
[binding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding)
>

<
[strength](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.strength)
value
=
"
required
"
 />

<
[valueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.valueSet)
value
=
"
http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types
"
 />

</
binding
>

</
element
>

</
differential
>

</
StructureDefinition
>

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.resourceType)
"
: 
"
StructureDefinition
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.id)
"
: 
"
bh-grant-info
"
,

"
[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.url)
"
: 
"
http://fhir.org/guides/onc/bhp/StructureDefinition/bh-grant-info
"
,

"
[version](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.version)
"
: 
"
0.2.0
"
,

"
[name](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.name)
"
: 
"
BehavioralHealthGrantInfo
"
,

"
[title](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.title)
"
: 
"
Behavioral Health Grant Funding Information
"
,

"
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.status)
"
: 
"
active
"
,

"
[experimental](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.experimental)
"
: 
true
,

"
[description](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.description)
"
: 
"
This profile defines the structure and terminology for Observations related to Program ID, number, and funding type. Feedback is requested throughout this profile, specifically do standard concepts exist for .category, .code, and .value[x]? Also, use of a complex extension to represent both grant number and program ID.
"
,

"
[fhirVersion](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.fhirVersion)
"
: 
"
4.0.1
"
,

"
[kind](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.kind)
"
: 
"
resource
"
,

"
[abstract](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.abstract)
"
: 
false
,

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.type)
"
: 
"
Observation
"
,

"
[baseDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.baseDefinition)
"
: 
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-simple-observation
"
,

"
[derivation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.derivation)
"
: 
"
constraint
"
,

"
[differential](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential)
"
: 
{

"
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
"
: 
[

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Observation.extension
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Observation.extension
"
,

"
[slicing](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing)
"
: 
{

"
[discriminator](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.discriminator)
"
: 
[

{

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.discriminator.type)
"
: 
"
value
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.discriminator.path)
"
: 
"
url
"

}

]
,

"
[ordered](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.ordered)
"
: 
false
,

"
[rules](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.slicing.rules)
"
: 
"
open
"

}

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Observation.extension:program-info
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Observation.extension
"
,

"
[sliceName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.sliceName)
"
: 
"
program-info
"
,

"
[short](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.short)
"
: 
"
Program information including program ID and grant number
"
,

"
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
"
: 
0
,

"
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
"
: 
"
*
"
,

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
"
: 
[

{

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
"
: 
"
Extension
"
,

"
[profile](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.profile)
"
: 
[

"
http://fhir.org/guides/onc/bhp/StructureDefinition/program-info
"

]

}

]

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Observation.category:bh_funding
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Observation.category
"
,

"
[sliceName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.sliceName)
"
: 
"
bh_funding
"
,

"
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
"
: 
0
,

"
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
"
: 
"
*
"
,

"
[binding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding)
"
: 
{

"
[strength](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.strength)
"
: 
"
required
"
,

"
[valueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.valueSet)
"
: 
"
http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types
"

}

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Observation.performer
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Observation.performer
"
,

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
"
: 
[

{

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
"
: 
"
Reference
"
,

"
[targetProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.targetProfile)
"
: 
[

"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-organization
"

]
,

"
[_targetProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type._targetProfile)
"
: 
[

{

"
[extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type._targetProfile.extension)
"
: 
[

{

"
[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type._targetProfile.extension.url)
"
: 
"
http://hl7.org/fhir/StructureDefinition/elementdefinition-type-must-support
"
,

"
[valueBoolean](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type._targetProfile.extension.valueBoolean)
"
: 
false

}

]

}

]

}

]

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Observation.value[x]
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Observation.value[x]
"
,

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
"
: 
[

{

"
[extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.extension)
"
: 
[

{

"
[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.extension.url)
"
: 
"
http://hl7.org/fhir/StructureDefinition/elementdefinition-type-must-support
"
,

"
[valueBoolean](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.extension.valueBoolean)
"
: 
true

}

]
,

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
"
: 
"
CodeableConcept
"

}

]
,

"
[binding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding)
"
: 
{

"
[strength](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.strength)
"
: 
"
required
"
,

"
[valueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.valueSet)
"
: 
"
http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types
"

}

}

]

}

}

| | |
| :--- | :--- |
| bh-grant-info-observation-example-1 | [Observation/bh-grant-info-observation-example-1](ig-technical_artifacts-artifacts-example-bh-grant-info-observation-example-1.md) |

### Terminology Bindings

| | | |
| :--- | :--- | :--- |
| Observation.category:bh_funding | required | [http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types](ig-technical_artifacts-artifacts-valueset-bh-funding-types.md) |
| Observation.value[x] | required | [http://fhir.org/guides/onc/bhp/ValueSet/bh-funding-types](ig-technical_artifacts-artifacts-valueset-bh-funding-types.md) |

### Constraints

