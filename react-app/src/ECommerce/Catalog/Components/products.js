import React, { Component } from 'react';
import { Container, Content, Text, Card, Header, Body, Button, Title, CardItem, H2 } from 'native-base';
import { addProduct, listProducts, fetchProducts } from '../Actions/index.js';
import {bindActionCreators} from 'redux';
import {connect} from 'react-redux';
import {Image, ScrollView} from 'react-native'
import PropTypes from 'prop-types'


class Products extends Component{


    constructor(){
        super();
        this.onCardPressed = this.onCardPressed.bind(this);
    }

    componentDidMount(){
        this.props.fetchProducts(this.props.type);
    }

    onCardPressed(product){
        this.props.navigation.navigate('Product', {id: product.id})
    }


    render(){
        return(

                <Content padder>
                    <H2>{this.props.title}</H2>
                    <ScrollView
                        contentContainerStyle={{ paddingLeft: 15 }}
                        horizontal={true}
                        showsHorizontalScrollIndicator={false}
                        scrollEventThrottle={200}
                    >
                    {this.props.products.items.map((product, index) => {
                        return <Card key={index} >

                            <CardItem button={true} onPress={() => this.onCardPressed(product)}>
                                {product.image &&
                                    <Image source={{uri:product.image.file}} style={{width:150, height:150}}/>

                                }

                            </CardItem>
                            <CardItem>
                                <Text>
                                    {product.title}
                                </Text>
                            </CardItem>
                        </Card>

                    })}
                    </ScrollView>


                </Content>
        );
    }
}

Products.propTypes = {
    title: PropTypes.string.isRequired,
    type: PropTypes.string.isRequired
};

function mapStateToProps(state, props){
    return{
        products : state[props.type]
    };
}

function matchDispatchToProps(dispatch, props){
    return bindActionCreators({addProduct: addProduct, fetchProducts: fetchProducts, listProducts:listProducts}, dispatch)
}

export default connect(mapStateToProps, matchDispatchToProps)(Products);
